<section class="auth-wrap">
  <div class="auth-panel">
    <p class="eyebrow">REJOINS CINÉGO</p>
    <h1>Ton histoire<br><em>commence ici.</em></h1>
    <p class="auth-intro">Crée ton compte pour garder tes favoris et retrouver ton historique.</p>
    <?php if (!empty($error)): ?><div class="form-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <form method="post" action="/fr/Auth/register" class="auth-form">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <label>Nom d’utilisateur<input name="username" autocomplete="username" required minlength="3" maxlength="40" pattern="[A-Za-z0-9_]+"></label>
      <label>Adresse courriel<input type="email" name="email" autocomplete="email" required maxlength="190"></label>
      <label>Mot de passe<input type="password" name="password" autocomplete="new-password" required minlength="10"></label>
      <button class="primary-button auth-submit" type="submit">Créer mon compte <span>→</span></button>
    </form>
    <p class="auth-switch">Tu as déjà un compte ? <a href="/fr/Auth/login">Se connecter</a></p>
  </div>
  <div class="auth-aside"><div class="auth-aside-orbit"></div><span>UN COMPTE.</span><strong>DES MILLIERS<br>DE POSSIBILITÉS.</strong><small>BIENVENUE CHEZ CINÉGO</small></div>
</section>
