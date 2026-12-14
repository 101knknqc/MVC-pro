<section class="auth-wrap">
  <div class="auth-panel">
    <p class="eyebrow">BON RETOUR</p>
    <h1>Content de te<br><em>revoir.</em></h1>
    <p class="auth-intro">Connecte-toi à ton espace CinéGo pour retrouver tes découvertes.</p>
    <?php if (!empty($error)): ?><div class="form-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <form method="post" action="/fr/Auth/login" class="auth-form">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <label>Adresse courriel ou nom d’utilisateur<input name="identity" autocomplete="username" required maxlength="190"></label>
      <label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>
      <button class="primary-button auth-submit" type="submit">Se connecter <span>→</span></button>
    </form>
    <p class="auth-switch">Pas encore de compte ? <a href="/fr/Auth/register">Créer un compte</a></p>
  </div>
  <div class="auth-aside"><div class="auth-aside-orbit"></div><span>TON ESPACE.</span><strong>TES<br>HISTOIRES.</strong><small>FILMS · SÉRIES · FAVORIS</small></div>
</section>
