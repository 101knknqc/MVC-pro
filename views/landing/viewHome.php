<section class="hero">
  <div class="hero-glow"></div>
  <div class="hero-copy">
    <p class="eyebrow"><span></span> TON PROCHAIN COUP DE CŒUR</p>
    <h1>Le prochain<br>grand <em>frisson</em><br>commence ici.</h1>
    <p class="hero-description">Explore des films et des séries, retrouve tes favoris et reprends ton visionnement quand tu veux.</p>
    <a class="primary-button" href="#catalogue">Explorer le catalogue <span>→</span></a>
  </div>
  <div class="hero-art" aria-hidden="true"><div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div><div class="art-ticket">CINÉ<br><b>GO</b><small>PLAY YOUR STORY</small></div><div class="art-dot"></div></div>
  <div class="hero-bottom"><span>01 / DÉCOUVRIR</span><span>FILMS&nbsp; · &nbsp;SÉRIES&nbsp; · &nbsp;HISTOIRES</span></div>
</section>
<section class="catalogue-section" id="catalogue">
  <div class="section-heading"><div><p class="eyebrow">À L'AFFICHE</p><h2>À découvrir</h2></div><span class="section-note">Une sélection mise à jour par l'équipe CinéGo</span></div>
  <?php if (empty($items)): ?>
    <div class="empty-state"><div class="empty-icon">✳</div><h3>Le catalogue se prépare.</h3><p>Les premiers films et séries apparaîtront ici dès que la base de données sera installée et que l'équipe aura publié du contenu.</p></div>
  <?php else: ?>
    <div class="title-grid">
      <?php foreach ($items as $item): ?>
        <article class="title-card">
          <div class="poster"><?php if (!empty($item['poster'])): ?><img src="<?= htmlspecialchars($item['poster'], ENT_QUOTES, 'UTF-8') ?>" alt="Affiche de <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>"><?php else: ?><span>CINÉGO</span><?php endif; ?><i><?= $item['type'] === 'series' ? 'SÉRIE' : 'FILM' ?></i></div>
          <h3><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p><?= (int)$item['release_year'] ?> · <?= htmlspecialchars(mb_strimwidth($item['synopsis'] ?? '', 0, 90, '…'), ENT_QUOTES, 'UTF-8') ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
