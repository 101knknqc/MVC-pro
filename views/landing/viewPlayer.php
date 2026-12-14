<?php
require_once __DIR__ . '/../../models/HeiwaStream.php';
$h=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
$embedUrl=HeiwaStream::episode((int)($episode['tmdb_id']??0),(int)$episode['season_number'],(int)$episode['episode_number']);
?>
<section class="page-shell player-shell">
 <a class="back-link" href="<?= BASE_URL ?>/fr/Catalogue/show/<?= $h($episode['slug']) ?>">← Retour à la fiche</a>
 <p class="eyebrow"><?= $h($episode['series_title']) ?> · SAISON <?= (int)$episode['season_number'] ?> · ÉPISODE <?= (int)$episode['episode_number'] ?></p>
 <h1><?= $h($episode['title']) ?></h1>
 <?php if($embedUrl): ?>
  <div class="cinego-heiwa-frame"><iframe src="<?= $h($embedUrl) ?>" title="<?= $h($episode['series_title'].' — '.$episode['title']) ?>" allowfullscreen allow="autoplay; fullscreen; picture-in-picture" loading="lazy" referrerpolicy="origin"></iframe></div>
 <?php else: ?>
  <div class="empty-state"><h3>Lecteur indisponible</h3><p>Ajoute l'identifiant TMDB de cette série dans l'administration CinéGo et vérifie l'identifiant public HeiwaStream.</p></div>
 <?php endif ?>
</section>
<style>.cinego-heiwa-frame{position:relative;width:100%;aspect-ratio:16/9;background:#08090d;border-radius:16px;overflow:hidden}.cinego-heiwa-frame iframe{position:absolute;inset:0;width:100%;height:100%;border:0}</style>
