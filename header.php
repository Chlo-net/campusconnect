<?php /* header.php : haut de page commun. Variables attendues : $page ('offres' ou 'entreprises') et $titre. */ ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> – CampusConnect</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <div class="bar">
    <strong>CampusConnect</strong>
    <nav>
      <a href="index.php"       <?= $page === 'offres'      ? 'class="actif"' : '' ?>>Offres</a>
      <a href="entreprises.php" <?= $page === 'entreprises' ? 'class="actif"' : '' ?>>Entreprises</a>
    </nav>
  </div>
</header>
<main>
<?php if (isset($_SESSION['message'])): ?>
  <p class="message <?= $_SESSION['message']['erreur'] ? 'erreur' : 'ok' ?>"><?= e($_SESSION['message']['texte']) ?></p>
  <?php unset($_SESSION['message']); // affiché une seule fois ?>
<?php endif; ?>
