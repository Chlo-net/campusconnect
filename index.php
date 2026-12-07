<?php
// index.php : liste des offres (avec recherche et filtres) + suppression d'une offre.
require 'db.php';

// --- Suppression : le bouton « Supprimer » envoie un formulaire POST avec l'id.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM offres WHERE id = ?');
    $stmt->execute([(int) $_POST['id']]);
    message('Offre supprimée.');
    rediriger('index.php');
}

// --- Lecture des filtres (dans l'URL : index.php?q=web&statut=ouverte).
$q      = trim($_GET['q'] ?? '');
$statut = $_GET['statut'] ?? '';
$type   = $_GET['type'] ?? '';

// --- Construction de la requête : on ajoute une condition par filtre rempli.
$sql = 'SELECT offres.*, entreprises.nom AS entreprise, entreprises.ville
        FROM offres
        JOIN entreprises ON entreprises.id = offres.entreprise_id
        WHERE (offres.titre LIKE ? OR entreprises.nom LIKE ?)';
$params = ["%$q%", "%$q%"];
if ($statut !== '') { $sql .= ' AND offres.statut = ?'; $params[] = $statut; }
if ($type   !== '') { $sql .= ' AND offres.type = ?';   $params[] = $type; }
$sql .= ' ORDER BY offres.id DESC';

$stmt = $pdo->prepare($sql);   // requête préparée : protège contre l'injection SQL
$stmt->execute($params);
$offres = $stmt->fetchAll();

$page  = 'offres';
$titre = 'Offres de stage';
require 'header.php';
?>

<div class="entete">
  <h1>Offres de stage</h1>
  <a class="btn principal" href="offre.php">Ajouter une offre</a>
</div>

<form method="get" class="filtres">
  <input type="search" name="q" placeholder="Rechercher un titre ou une entreprise" value="<?= e($q) ?>">
  <select name="statut">
    <option value="">Tous les statuts</option>
    <option value="ouverte"  <?= $statut === 'ouverte'  ? 'selected' : '' ?>>Ouvertes</option>
    <option value="clôturée" <?= $statut === 'clôturée' ? 'selected' : '' ?>>Clôturées</option>
  </select>
  <select name="type">
    <option value="">Tous les types</option>
    <option value="stage"      <?= $type === 'stage'      ? 'selected' : '' ?>>Stages</option>
    <option value="alternance" <?= $type === 'alternance' ? 'selected' : '' ?>>Alternances</option>
  </select>
  <button class="btn">Filtrer</button>
</form>

<?php if (count($offres) === 0): ?>
  <p class="vide">Aucune offre ne correspond.</p>
<?php endif; ?>

<?php foreach ($offres as $o): ?>
  <article class="carte">
    <div>
      <h3><?= e($o['titre']) ?></h3>
      <p class="meta"><?= e($o['entreprise']) ?>, <?= e($o['ville']) ?></p>
      <p class="meta"><?= e($o['description']) ?></p>
      <span class="chip"><?= e(ucfirst($o['type'])) ?></span>
      <span class="chip <?= $o['statut'] === 'ouverte' ? 'vert' : '' ?>"><?= e(ucfirst($o['statut'])) ?></span>
    </div>
    <div class="actions">
      <a class="btn" href="offre.php?id=<?= $o['id'] ?>">Modifier</a>
      <form method="post" onsubmit="return confirm('Supprimer cette offre ?')">
        <input type="hidden" name="id" value="<?= $o['id'] ?>">
        <button class="btn">Supprimer</button>
      </form>
    </div>
  </article>
<?php endforeach; ?>

<?php require 'footer.php'; ?>
