<?php $h=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); ?>
<section class="page-shell">
  <div class="page-heading"><p class="eyebrow">LA COLLECTION CINÉGO</p><h1>Le catalogue<span>.</span></h1><p>Des histoires à découvrir, des univers à explorer.</p></div>
  <form class="catalogue-filters" method="get" action="<?= BASE_URL ?>/fr/Catalogue"><input name="q" value="<?= $h($query) ?>" placeholder="Rechercher un film ou une série…"><select name="type"><option value="">Tout le catalogue</option><option value="movie" <?= $type==='movie'?'selected':'' ?>>Films</option><option value="series" <?= $type==='series'?'selected':'' ?>>Séries</option></select><button class="primary-button" type="submit">Rechercher →</button></form>
  <div class="catalogue-meta"><span><?= (int)$result['total'] ?> résultat(s)</span><span>Page <?= (int)$result['page'] ?> / <?= (int)$result['pages'] ?></span></div>
  <?php if(!$result['items']): ?><div class="empty-state"><div class="empty-icon">✳</div><h3>Aucun contenu trouvé.</h3><p>Essaie un autre mot-clé ou reviens plus tard.</p></div><?php else: ?>
  <div class="title-grid"><?php foreach($result['items'] as $item): ?><a class="title-card" href="<?= BASE_URL ?>/fr/Catalogue/show/<?= rawurlencode($item['slug']) ?>"><div class="poster"><?php if($item['poster']): ?><img loading="lazy" src="<?= $h($item['poster']) ?>" alt="Affiche de <?= $h($item['title']) ?>"><?php else: ?><span>CINÉGO</span><?php endif ?><i><?= $item['type']==='series'?'SÉRIE':'FILM' ?></i></div><h3><?= $h($item['title']) ?></h3><p><?= (int)$item['release_year'] ?> · <?= $h(mb_strimwidth($item['synopsis']??'',0,90,'…')) ?></p></a><?php endforeach ?></div>
  <?php endif ?>
  <?php if($result['pages']>1): ?><nav class="pagination"><?php for($p=1;$p<=$result['pages'];$p++): ?><a class="<?= $p===$result['page']?'active':'' ?>" href="?q=<?= rawurlencode($query) ?>&type=<?= rawurlencode($type) ?>&page=<?= $p ?>"><?= $p ?></a><?php endfor ?></nav><?php endif ?>
</section>
