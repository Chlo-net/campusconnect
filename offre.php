<?php
// offre.php : formulaire pour AJOUTER (offre.php) ou MODIFIER (offre.php?id=3) une offre.
require 'db.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);   // 0 = nouvelle offre
$entreprises = $pdo->query('SELECT id, nom FROM entreprises ORDER BY nom')->fetchAll();

// Valeurs par défaut du formulaire.
$offre = ['titre' => '', 'type' => 'stage', 'statut' => 'ouverte', 'description' => '', 'entreprise_id' => ''];

// En modification : on charge l'offre existante.
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM offres WHERE id = ?');
    $stmt->execute([$id]);
    $offre = $stmt->fetch();
    if (!$offre) { http_response_code(404); exit('Offre introuvable.'); }
}

$erreurs = [];

// Le formulaire a été envoyé ?
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Récupérer les champs.
    $offre = [
        'titre'         => trim($_POST['titre'] ?? ''),
        'type'          => $_POST['type'] ?? '',
        'statut'        => $_POST['statut'] ?? '',
        'description'   => trim($_POST['description'] ?? ''),
        'entreprise_id' => (int) ($_POST['entreprise_id'] ?? 0),
    ];

    // 2) Valider : on remplit $erreurs[champ] = message.
    if ($offre['titre'] === '') {
        $erreurs['titre'] = 'Le titre est obligatoire.';
    }
    if (!in_array($offre['type'], ['stage', 'alternance'])) {
        $erreurs['type'] = 'Choisissez un type.';
    }
    if (!in_array($offre['statut'], ['ouverte', 'clôturée'])) {
        $erreurs['statut'] = 'Choisissez un statut.';
    }
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM entreprises WHERE id = ?');
    $stmt->execute([$offre['entreprise_id']]);
    if ($stmt->fetchColumn() == 0) {
        $erreurs['entreprise_id'] = 'Choisissez une entreprise existante.';
    }

    // 3) Pas d'erreur : on enregistre puis on retourne à la liste.
    if (!$erreurs) {
        $valeurs = [$offre['titre'], $offre['type'], $offre['statut'], $offre['description'], $offre['entreprise_id']];
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE offres SET titre=?, type=?, statut=?, description=?, entreprise_id=? WHERE id=?');
            $stmt->execute([...$valeurs, $id]);
            message('Modifications enregistrées.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO offres (titre, type, statut, description, entreprise_id) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute($valeurs);
            message('Offre créée.');
        }
        rediriger('index.php');
    }
    // Sinon, on continue : la page se réaffiche avec les erreurs et les valeurs saisies.
}

$page  = 'offres';
$titre = $id > 0 ? 'Modifier l’offre' : 'Ajouter une offre';
require 'header.php';
?>

<h1><?= e($titre) ?></h1>

<form method="post" class="formulaire">
  <input type="hidden" name="id" value="<?= $id ?>">

  <label>Titre *
    <input name="titre" value="<?= e($offre['titre']) ?>">
    <?php if (isset($erreurs['titre'])): ?><span class="err"><?= e($erreurs['titre']) ?></span><?php endif; ?>
  </label>

  <label>Entreprise *
    <select name="entreprise_id">
      <option value="">Choisir…</option>
      <?php foreach ($entreprises as $en): ?>
        <option value="<?= $en['id'] ?>" <?= $en['id'] == $offre['entreprise_id'] ? 'selected' : '' ?>><?= e($en['nom']) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($erreurs['entreprise_id'])): ?><span class="err"><?= e($erreurs['entreprise_id']) ?></span><?php endif; ?>
  </label>

  <label>Type *
    <select name="type">
      <option value="stage"      <?= $offre['type'] === 'stage'      ? 'selected' : '' ?>>Stage</option>
      <option value="alternance" <?= $offre['type'] === 'alternance' ? 'selected' : '' ?>>Alternance</option>
    </select>
  </label>

  <label>Statut *
    <select name="statut">
      <option value="ouverte"  <?= $offre['statut'] === 'ouverte'  ? 'selected' : '' ?>>Ouverte</option>
      <option value="clôturée" <?= $offre['statut'] === 'clôturée' ? 'selected' : '' ?>>Clôturée</option>
    </select>
  </label>

  <label>Description
    <textarea name="description" rows="3"><?= e($offre['description']) ?></textarea>
  </label>

  <a class="btn" href="index.php">Annuler</a>
  <button class="btn principal">Enregistrer l’offre</button>
</form>

<?php require 'footer.php'; ?>
