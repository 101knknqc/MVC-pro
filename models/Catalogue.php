<?php
declare(strict_types=1);
require_once __DIR__ . '/Database.php';

final class Catalogue
{
    public function latest(int $limit = 12): array {
        $limit = max(1, min(48, $limit));
        return Database::connection()->query('SELECT id,title,slug,type,synopsis,poster,release_year FROM titles WHERE status="published" ORDER BY created_at DESC LIMIT '.$limit)->fetchAll();
    }

    public function search(string $query = '', string $type = '', int $page = 1, int $perPage = 18): array {
        $db = Database::connection();
        $where = ['status = "published"']; $params = [];
        if ($query !== '') { $where[] = '(title LIKE :q OR synopsis LIKE :q2)'; $params['q'] = '%'.$query.'%'; $params['q2'] = '%'.$query.'%'; }
        if (in_array($type, ['movie','series'], true)) { $where[] = 'type = :type'; $params['type'] = $type; }
        $clause = implode(' AND ', $where);
        $count = $db->prepare('SELECT COUNT(*) FROM titles WHERE '.$clause); $count->execute($params);
        $total = (int)$count->fetchColumn(); $pages = max(1, (int)ceil($total / $perPage)); $page = max(1, min($pages, $page));
        $stmt = $db->prepare('SELECT id,title,slug,type,synopsis,poster,backdrop,release_year FROM titles WHERE '.$clause.' ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        foreach ($params as $key=>$value) $stmt->bindValue(':'.$key, $value);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT); $stmt->bindValue(':offset', ($page-1)*$perPage, PDO::PARAM_INT); $stmt->execute();
        return ['items'=>$stmt->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>$pages];
    }

    public function findBySlug(string $slug): ?array {
        $stmt = Database::connection()->prepare('SELECT * FROM titles WHERE slug=:slug AND status="published" LIMIT 1');
        $stmt->execute(['slug'=>$slug]); $title = $stmt->fetch();
        if (!$title) return null;
        $title['seasons'] = [];
        if ($title['type'] === 'series') {
            $s = Database::connection()->prepare('SELECT id,season_number,name FROM seasons WHERE title_id=:id ORDER BY season_number');
            $s->execute(['id'=>$title['id']]);
            foreach ($s->fetchAll() as $season) {
                $e = Database::connection()->prepare('SELECT id,episode_number,title,synopsis,duration_seconds FROM episodes WHERE season_id=:id ORDER BY episode_number');
                $e->execute(['id'=>$season['id']]); $season['episodes'] = $e->fetchAll(); $title['seasons'][] = $season;
            }
        }
        return $title;
    }

    public function episode(int $id): ?array {
        $stmt = Database::connection()->prepare('SELECT e.*,s.season_number,t.id AS title_id,t.tmdb_id,t.title AS series_title,t.slug FROM episodes e JOIN seasons s ON s.id=e.season_id JOIN titles t ON t.id=s.title_id WHERE e.id=:id AND t.status="published" LIMIT 1');
        $stmt->execute(['id'=>$id]); return $stmt->fetch() ?: null;
    }

    public function isFavorite(int $userId, int $titleId): bool {
        $s=Database::connection()->prepare('SELECT 1 FROM favorites WHERE user_id=:u AND title_id=:t'); $s->execute(['u'=>$userId,'t'=>$titleId]); return (bool)$s->fetchColumn();
    }

    public function toggleFavorite(int $userId, int $titleId): void {
        $db=Database::connection();
        if ($this->isFavorite($userId,$titleId)) { $s=$db->prepare('DELETE FROM favorites WHERE user_id=:u AND title_id=:t'); $s->execute(['u'=>$userId,'t'=>$titleId]); }
        else { $s=$db->prepare('INSERT IGNORE INTO favorites(user_id,title_id) VALUES(:u,:t)'); $s->execute(['u'=>$userId,'t'=>$titleId]); }
    }

    public function favorites(int $userId): array {
        $s=Database::connection()->prepare('SELECT t.* FROM favorites f JOIN titles t ON t.id=f.title_id WHERE f.user_id=:u ORDER BY f.created_at DESC'); $s->execute(['u'=>$userId]); return $s->fetchAll();
    }

    public function history(int $userId): array {
        $s=Database::connection()->prepare('SELECT h.progress_seconds,h.completed,h.updated_at,t.title,t.slug,t.poster,t.type FROM watch_history h JOIN titles t ON t.id=h.title_id WHERE h.user_id=:u ORDER BY h.updated_at DESC LIMIT 20'); $s->execute(['u'=>$userId]); return $s->fetchAll();
    }

    public function saveProgress(int $userId,int $titleId,int $seconds): void {
        $s=Database::connection()->prepare('INSERT INTO watch_history(user_id,title_id,progress_seconds,completed) VALUES(:u,:t,:p,0) ON DUPLICATE KEY UPDATE progress_seconds=VALUES(progress_seconds),completed=0,updated_at=CURRENT_TIMESTAMP');
        $s->execute(['u'=>$userId,'t'=>$titleId,'p'=>max(0,$seconds)]);
    }

    public function createRequest(int $userId,string $title,string $type,string $details): void {
        $s=Database::connection()->prepare('INSERT INTO requests(user_id,title,type,details) VALUES(:u,:t,:type,:details)');
        $s->execute(['u'=>$userId,'t'=>$title,'type'=>$type,'details'=>$details]);
    }

    public function adminStats(): array {
        $db=Database::connection();
        return ['titles'=>(int)$db->query('SELECT COUNT(*) FROM titles')->fetchColumn(),'members'=>(int)$db->query('SELECT COUNT(*) FROM users')->fetchColumn(),'requests'=>(int)$db->query('SELECT COUNT(*) FROM requests WHERE status="pending"')->fetchColumn(),'reports'=>(int)$db->query('SELECT COUNT(*) FROM reports WHERE status IN ("open","reviewing")')->fetchColumn()];
    }

    public function adminTitles(): array { return Database::connection()->query('SELECT * FROM titles ORDER BY created_at DESC')->fetchAll(); }
    public function saveTitle(array $data): int {
        $db=Database::connection(); $id=(int)($data['id']??0); $title=trim((string)$data['title']); $slug=trim((string)($data['slug']??''));
        if ($title==='') throw new DomainException('Le titre est obligatoire.');
        if ($slug==='') { $slug=iconv('UTF-8','ASCII//TRANSLIT//IGNORE',$title) ?: $title; $slug=strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/','-',$slug),'-')); }
        $slug=preg_replace('/[^a-z0-9-]/','',strtolower($slug)); if ($slug==='') throw new DomainException('Le slug est invalide.');
        $data['type']=in_array($data['type']??'', ['movie','series'],true)?$data['type']:'movie';
        $data['status']=in_array($data['status']??'', ['draft','published','archived'],true)?$data['status']:'draft';
        $values=['title'=>$title,'slug'=>$slug,'type'=>$data['type'],'synopsis'=>trim((string)($data['synopsis']??'')),'poster'=>trim((string)($data['poster']??'')),'backdrop'=>trim((string)($data['backdrop']??'')),'release_year'=>!empty($data['release_year'])?(int)$data['release_year']:null,'status'=>$data['status'],'tmdb_id'=>!empty($data['tmdb_id'])?max(0,(int)$data['tmdb_id']):null,'stream_url'=>trim((string)($data['stream_url']??''))];
        if ($id>0) { $values['id']=$id; $s=$db->prepare('UPDATE titles SET title=:title,slug=:slug,type=:type,synopsis=:synopsis,poster=:poster,backdrop=:backdrop,release_year=:release_year,status=:status,tmdb_id=:tmdb_id,stream_url=:stream_url WHERE id=:id'); $s->execute($values); return $id; }
        $s=$db->prepare('INSERT INTO titles(title,slug,type,synopsis,poster,backdrop,release_year,status,tmdb_id,stream_url) VALUES(:title,:slug,:type,:synopsis,:poster,:backdrop,:release_year,:status,:tmdb_id,:stream_url)'); $s->execute($values); return (int)$db->lastInsertId();
    }
    public function deleteTitle(int $id): void { $s=Database::connection()->prepare('DELETE FROM titles WHERE id=:id'); $s->execute(['id'=>$id]); }
    public function adminUsers(): array { return Database::connection()->query('SELECT id,username,email,role,created_at FROM users ORDER BY created_at DESC')->fetchAll(); }
    public function setUserRole(int $id,string $role): void { if (!in_array($role,['member','moderator','admin'],true)) throw new DomainException('Rôle invalide.'); $s=Database::connection()->prepare('UPDATE users SET role=:r WHERE id=:id'); $s->execute(['r'=>$role,'id'=>$id]); }
    public function adminRequests(): array { return Database::connection()->query('SELECT r.*,u.username FROM requests r JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC')->fetchAll(); }
    public function updateRequest(int $id,string $status): void { if(!in_array($status,['pending','accepted','rejected','completed'],true)) return; $s=Database::connection()->prepare('UPDATE requests SET status=:s WHERE id=:id'); $s->execute(['s'=>$status,'id'=>$id]); }
    public function adminReports(): array { return Database::connection()->query('SELECT r.*,u.username,t.title AS title_name FROM reports r JOIN users u ON u.id=r.user_id LEFT JOIN titles t ON t.id=r.title_id ORDER BY r.created_at DESC')->fetchAll(); }
    public function updateReport(int $id,string $status): void { if(!in_array($status,['open','reviewing','resolved','dismissed'],true)) return; $s=Database::connection()->prepare('UPDATE reports SET status=:s WHERE id=:id'); $s->execute(['s'=>$status,'id'=>$id]); }
    public function addEpisode(int $titleId,int $seasonNumber,int $episodeNumber,string $title,string $url,string $synopsis=''): void {
        $db=Database::connection(); $s=$db->prepare('SELECT id FROM seasons WHERE title_id=:t AND season_number=:n'); $s->execute(['t'=>$titleId,'n'=>$seasonNumber]); $seasonId=$s->fetchColumn();
        if(!$seasonId){$s=$db->prepare('INSERT INTO seasons(title_id,season_number) VALUES(:t,:n)');$s->execute(['t'=>$titleId,'n'=>$seasonNumber]);$seasonId=$db->lastInsertId();}
        $s=$db->prepare('INSERT INTO episodes(season_id,episode_number,title,synopsis,stream_url) VALUES(:s,:n,:t,:d,:u)');$s->execute(['s'=>$seasonId,'n'=>$episodeNumber,'t'=>$title,'d'=>$synopsis,'u'=>$url]);
    }
}
