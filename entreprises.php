<?php
// entreprises.php : liste des entreprises + suppression (refusée si l'entreprise a encore des offres).
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];

    // Règle métier : on ne supprime pas une entreprise qui a encore des offres.
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM offres WHERE entreprise_id = ?');
    $stmt->execute([$id]);
    $nb = $stmt->fetchColumn();

    if ($nb > 0) {
        message("Cette entreprise a encore $nb offre(s). Supprimez-les d’abord.", true);
    } else {
        $stmt = $pdo->prepare('DELETE FROM entreprises WHERE id = ?');
        $stmt->execute([$id]);
        message('Entreprise supprimée.');
    }
    rediriger('entreprises.php');
}

$q = trim($_GET['q'] ?? '');

// COUNT(offres.id) + LEFT JOIN : compte les offres de chaque entreprise (0 si aucune).
$stmt = $pdo->prepare('SELECT entreprises.*, COUNT(offres.id) AS nb_offres
                       FROM entreprises
                       LEFT JOIN offres ON offres.entreprise_id = entreprises.id
                       WHERE entreprises.nom LIKE ? OR entreprises.secteur LIKE ? OR entreprises.ville LIKE ?
                       GROUP BY entreprises.id
                       ORDER BY entreprises.nom');
$stmt->execute(["%$q%", "%$q%", "%$q%"]);
$entreprises = $stmt->fetchAll();

$page  = 'entreprises';
$titre = 'Entreprises partenaires';
require 'header.php';
?>

<div class="entete">
  <h1>Entreprises partenaires</h1>
  <a class="btn principal" href="entreprise.php">Ajouter une entreprise</a>
</div>

<form method="get" class="filtres">
  <input type="search" name="q" placeholder="Rechercher un nom, un secteur, une ville" value="<?= e($q) ?>">
  <button class="btn">Rechercher</button>
</form>

<?php if (count($entreprises) === 0): ?>
  <p class="vide">Aucune entreprise ne correspond.</p>
<?php endif; ?>

<?php foreach ($entreprises as $en): ?>
  <article class="carte">
    <div>
      <h3><?= e($en['nom']) ?></h3>
      <p class="meta"><?= e($en['secteur']) ?><?= $en['secteur'] && $en['ville'] ? ', ' : '' ?><?= e($en['ville']) ?></p>
      <span class="chip"><?= $en['nb_offres'] ?> offre(s)</span>
      <?php if ($en['site_web']): ?>
        <a class="chip" href="<?= e($en['site_web']) ?>" target="_blank" rel="noopener">Site web</a>
      <?php endif; ?>
    </div>
    <div class="actions">
      <a class="btn" href="entreprise.php?id=<?= $en['id'] ?>">Modifier</a>
      <form method="post" onsubmit="return confirm('Supprimer cette entreprise ?')">
        <input type="hidden" name="id" value="<?= $en['id'] ?>">
        <button class="btn">Supprimer</button>
      </form>
    </div>
  </article>
<?php endforeach; ?>

<?php require 'footer.php'; ?>
