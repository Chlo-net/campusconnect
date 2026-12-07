<?php
// entreprise.php : formulaire pour AJOUTER (entreprise.php) ou MODIFIER (entreprise.php?id=2) une entreprise.
require 'db.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$entreprise = ['nom' => '', 'secteur' => '', 'ville' => '', 'site_web' => ''];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM entreprises WHERE id = ?');
    $stmt->execute([$id]);
    $entreprise = $stmt->fetch();
    if (!$entreprise) { http_response_code(404); exit('Entreprise introuvable.'); }
}

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entreprise = [
        'nom'      => trim($_POST['nom'] ?? ''),
        'secteur'  => trim($_POST['secteur'] ?? ''),
        'ville'    => trim($_POST['ville'] ?? ''),
        'site_web' => trim($_POST['site_web'] ?? ''),
    ];

    if ($entreprise['nom'] === '') {
        $erreurs['nom'] = 'Le nom de l’entreprise est obligatoire.';
    }
    // Le site web est facultatif, mais s'il est rempli il doit être une URL http(s) valide.
    if ($entreprise['site_web'] !== '' &&
        (!filter_var($entreprise['site_web'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#', $entreprise['site_web']))) {
        $erreurs['site_web'] = 'Saisissez une URL complète, par exemple https://entreprise.fr.';
    }

    if (!$erreurs) {
        $valeurs = array_values($entreprise);   // [nom, secteur, ville, site_web]
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE entreprises SET nom=?, secteur=?, ville=?, site_web=? WHERE id=?');
            $stmt->execute([...$valeurs, $id]);
            message('Modifications enregistrées.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO entreprises (nom, secteur, ville, site_web) VALUES (?, ?, ?, ?)');
            $stmt->execute($valeurs);
            message('Entreprise créée.');
        }
        rediriger('entreprises.php');
    }
}

$page  = 'entreprises';
$titre = $id > 0 ? 'Modifier l’entreprise' : 'Ajouter une entreprise';
require 'header.php';
?>

<h1><?= e($titre) ?></h1>

<form method="post" class="formulaire">
  <input type="hidden" name="id" value="<?= $id ?>">

  <label>Nom *
    <input name="nom" value="<?= e($entreprise['nom']) ?>">
    <?php if (isset($erreurs['nom'])): ?><span class="err"><?= e($erreurs['nom']) ?></span><?php endif; ?>
  </label>

  <label>Secteur
    <input name="secteur" value="<?= e($entreprise['secteur']) ?>">
  </label>

  <label>Ville
    <input name="ville" value="<?= e($entreprise['ville']) ?>">
  </label>

  <label>Site web
    <input name="site_web" placeholder="https://entreprise.fr" value="<?= e($entreprise['site_web']) ?>">
    <?php if (isset($erreurs['site_web'])): ?><span class="err"><?= e($erreurs['site_web']) ?></span><?php endif; ?>
  </label>

  <a class="btn" href="entreprises.php">Annuler</a>
  <button class="btn principal">Enregistrer l’entreprise</button>
</form>

<?php require 'footer.php'; ?>
