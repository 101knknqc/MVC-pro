<?php
declare(strict_types=1);
require_once __DIR__ . '/Database.php';

/**
 * Importeur officiel HeiwaStream. Toutes les requêtes API sont exécutées côté serveur.
 * La clé hs_... n'est jamais rendue dans les pages HTML.
 */
final class HeiwaImporter
{
    private const API = 'https://heiwastream.fr/api/v1';
    private PDO $db;
    private string $key;

    public function __construct()
    {
        $this->db = Database::connection();
        $this->key = defined('HEIWA_API_KEY') ? (string)HEIWA_API_KEY : '';
        if ($this->key === '') throw new RuntimeException("La clé API HeiwaStream n'est pas configurée dans config.local.php.");
        if (!function_exists('curl_init')) throw new RuntimeException("L'extension PHP cURL doit être activée pour importer le catalogue.");
    }

    private function fetch(string $path, string $stateKey): ?array
    {
        $s = $this->db->prepare('SELECT etag FROM heiwa_sync_state WHERE sync_key=:k');
        $s->execute(['k'=>$stateKey]);
        $etag = $s->fetchColumn();

        $ch = curl_init(self::API . $path);
        $headers = ['Authorization: Bearer ' . $this->key, 'Accept: application/json'];
        if ($etag) $headers[] = 'If-None-Match: ' . $etag;
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 180,
            CURLOPT_ENCODING => '',
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERAGENT => 'CineGo/1.0',
            CURLOPT_HEADER => true,
        ]);
        $raw = curl_exec($ch);
        if ($raw === false) { $error = curl_error($ch); curl_close($ch); throw new RuntimeException('Connexion HeiwaStream impossible : ' . $error); }
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);
        $responseHeaders = substr($raw, 0, $headerSize);
        $body = substr($raw, $headerSize);

        if ($status === 304) return null;
        if ($status === 503) throw new RuntimeException("HeiwaStream prépare son export (503). Réessaie dans quelques instants.");
        if ($status < 200 || $status >= 300) throw new RuntimeException("HeiwaStream a répondu HTTP {$status} sur {$path}. Vérifie ta clé API et les limites d'export.");
        $json = json_decode($body, true);
        if (!is_array($json) || !isset($json['results']) || !is_array($json['results'])) throw new RuntimeException("Réponse invalide reçue de HeiwaStream ({$path}).");

        if (preg_match('/^ETag:\s*(.+)$/mi', $responseHeaders, $m)) {
            $save = $this->db->prepare('INSERT INTO heiwa_sync_state(sync_key,etag,updated_at) VALUES(:k,:e,NOW()) ON DUPLICATE KEY UPDATE etag=VALUES(etag),updated_at=NOW()');
            $save->execute(['k'=>$stateKey,'e'=>trim($m[1])]);
        }
        return $json;
    }

    private function image(?string $path): ?string
    {
        if (!$path) return null;
        if (preg_match('~^https?://~i', $path)) return $path;
        return 'https://image.tmdb.org/t/p/w500/' . ltrim($path, '/');
    }

    private function slug(string $title, int $tmdb): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $title) ?: $title;
        $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $ascii), '-'));
        return ($base !== '' ? $base : 'titre') . '-' . $tmdb;
    }

    private function importTitles(array $rows, string $syncStarted): int
    {
        $count = 0;
        $find = $this->db->prepare('SELECT id FROM titles WHERE tmdb_id=:tmdb LIMIT 1');
        $insert = $this->db->prepare('INSERT INTO titles(title,slug,type,tmdb_id,synopsis,poster,backdrop,release_year,status,heiwa_metadata,heiwa_last_seen_at) VALUES(:title,:slug,:type,:tmdb,:synopsis,:poster,:backdrop,:year,"published",:metadata,:seen)');
        $update = $this->db->prepare('UPDATE titles SET title=:title,type=:type,status='published',synopsis=COALESCE(:synopsis,synopsis),poster=:poster,backdrop=:backdrop,release_year=:year,heiwa_metadata=:metadata,heiwa_last_seen_at=:seen WHERE id=:id');
        foreach ($rows as $row) {
            $tmdb = (int)($row['tmdb'] ?? $row['ids']['tmdb'] ?? 0);
            if ($tmdb < 1) continue;
            $typeRaw = strtolower((string)($row['type'] ?? ''));
            $type = in_array($typeRaw, ['tv','series','anime'], true) ? 'series' : 'movie';
            $title = trim((string)($row['title'] ?? ''));
            if ($title === '') continue;
            $date = (string)($row['release_date'] ?? '');
            $year = (int)($row['year'] ?? (strlen($date) >= 4 ? substr($date,0,4) : 0));
            $metadata = json_encode($row, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
            $values = ['title'=>$title,'type'=>$type,'tmdb'=>$tmdb,'synopsis'=>null,'poster'=>$this->image(isset($row['poster'])?(string)$row['poster']:null),'backdrop'=>$this->image(isset($row['backdrop'])?(string)$row['backdrop']:null),'year'=>$year > 0 ? $year : null,'metadata'=>$metadata,'seen'=>$syncStarted];
            $find->execute(['tmdb'=>$tmdb]); $id=$find->fetchColumn();
            if ($id) { $updateValues=$values; unset($updateValues['tmdb']); $updateValues['id']=(int)$id; $update->execute($updateValues); }
            else { $values['slug']=$this->slug($title,$tmdb); $insert->execute($values); }
            $count++;
        }
        return $count;
    }

    private function importEpisodes(array $rows): int
    {
        $count=0;
        $titleFind=$this->db->prepare('SELECT id FROM titles WHERE tmdb_id=:tmdb LIMIT 1');
        $seasonFind=$this->db->prepare('SELECT id FROM seasons WHERE title_id=:title AND season_number=:season LIMIT 1');
        $seasonInsert=$this->db->prepare('INSERT INTO seasons(title_id,season_number,name) VALUES(:title,:season,:name)');
        $episodeFind=$this->db->prepare('SELECT e.id FROM episodes e JOIN seasons s ON s.id=e.season_id WHERE s.title_id=:title AND s.season_number=:season AND e.episode_number=:episode LIMIT 1');
        $episodeInsert=$this->db->prepare('INSERT INTO episodes(season_id,episode_number,title,synopsis,heiwa_metadata) VALUES(:season,:episode,:title,NULL,:metadata)');
        $episodeUpdate=$this->db->prepare('UPDATE episodes SET title=:title,heiwa_metadata=:metadata WHERE id=:id');
        foreach ($rows as $series) {
            $tmdb=(int)($series['tmdb']??0); if($tmdb<1) continue;
            $titleFind->execute(['tmdb'=>$tmdb]); $titleId=$titleFind->fetchColumn();
            if(!$titleId) continue;
            foreach (($series['seasons']??[]) as $season) {
                $seasonNo=(int)($season['season']??0); if($seasonNo<1) continue;
                $seasonFind->execute(['title'=>$titleId,'season'=>$seasonNo]); $seasonId=$seasonFind->fetchColumn();
                if(!$seasonId){$seasonInsert->execute(['title'=>$titleId,'season'=>$seasonNo,'name'=>$season['name']??null]);$seasonId=(int)$this->db->lastInsertId();}
                foreach (($season['episodes']??[]) as $episode) {
                    $episodeNo=(int)($episode['episode']??0); if($episodeNo<1) continue;
                    $episodeTitle=trim((string)($episode['title']??('Épisode '.$episodeNo)));
                    $meta=json_encode($episode,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
                    $episodeFind->execute(['title'=>$titleId,'season'=>$seasonNo,'episode'=>$episodeNo]);$episodeId=$episodeFind->fetchColumn();
                    if($episodeId)$episodeUpdate->execute(['title'=>$episodeTitle,'metadata'=>$meta,'id'=>$episodeId]);
                    else $episodeInsert->execute(['season'=>$seasonId,'episode'=>$episodeNo,'title'=>$episodeTitle,'metadata'=>$meta]);
                    $count++;
                }
            }
        }
        return $count;
    }

    public function importAll(): array
    {
        @set_time_limit(0);
        @ini_set('memory_limit','768M');
        $this->db->beginTransaction();
        try {
            $titles=$this->fetch('/export/titles','titles');
            $episodes=$this->fetch('/export/episodes','episodes');
            $syncStarted=date('Y-m-d H:i:s');
            $titleCount=$titles ? $this->importTitles($titles['results'],$syncStarted) : 0;
            if($titles && count($titles['results'])>0){$prune=$this->db->prepare("UPDATE titles SET status='archived' WHERE heiwa_metadata IS NOT NULL AND (heiwa_last_seen_at IS NULL OR heiwa_last_seen_at < :started)");$prune->execute(['started'=>$syncStarted]);}
            $episodeCount=$episodes ? $this->importEpisodes($episodes['results']) : 0;
            $this->db->commit();
            return ['titles'=>$titleCount,'episodes'=>$episodeCount,'titles_unchanged'=>$titles===null,'episodes_unchanged'=>$episodes===null];
        } catch(Throwable $e) {
            if($this->db->inTransaction())$this->db->rollBack();
            throw $e;
        }
    }
}
