<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#101114">
  <meta name="description" content="CinéGo — découvre ton prochain film ou ta prochaine série.">
  <title><?= htmlspecialchars($title ?? 'CinéGo', ENT_QUOTES, 'UTF-8') ?> · CinéGo</title>
  <link rel="stylesheet" href="/assets/css/cinego.css">
  <link rel="stylesheet" href="/assets/css/auth.css">
  <script defer src="/assets/js/cinego.js"></script>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="/fr/"><span class="brand-mark">C</span> ciné<span>go</span></a>
    <nav><a href="/fr/">Accueil</a><a href="/fr/#catalogue">Catalogue</a></nav>
    <?php if (!empty($_SESSION['user'])): ?>
      <a class="account-link" href="/fr/Auth/logout">Déconnexion <span>↗</span></a>
    <?php else: ?>
      <a class="account-link" href="/fr/Auth/login">Connexion <span>↗</span></a>
    <?php endif; ?>
  </header>
  <main><?= $content ?></main>
  <footer class="footer"><span class="brand">ciné<span>go</span></span><p>Le cinéma, à ta façon.</p><small>© <?= date('Y') ?> CinéGo</small></footer>
</body>
</html>
