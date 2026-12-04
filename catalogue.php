<?php
// catalogue.php : Affichage et filtrage du catalogue
require_once 'data/livres.php';
require_once 'includes/fonctions.php';

// Récupération de la catégorie depuis l'URL si elle existe
$categorieFiltre = isset($_GET['categorie']) ? trim($_GET['categorie']) : '';

// Extraction de toutes les catégories uniques pour générer les liens de filtre
$categories = [];
foreach ($livres as $livre) {
    if (!in_array($livre['categorie'], $categories)) {
        $categories[] = $livre['categorie'];
    }
}

// Application du filtre si demandé
if ($categorieFiltre !== '') {
    $livresAffiches = filtrerParCategorie($livres, $categorieFiltre);
} else {
    $livresAffiches = $livres;
}

include 'includes/header.php';
?>

<h2>Catalogue des livres</h2>

<!-- Menu de filtrage par catégorie -->
<div class="filtre-container">
    <p><strong>Filtrer par catégorie :</strong></p>
    <ul class="filtre-list">
        <li><a href="catalogue.php" class="<?php echo $categorieFiltre === '' ? 'active' : ''; ?>">Tous</a></li>
        <?php foreach ($categories as $cat): ?>
            <li>
                <a href="catalogue.php?categorie=<?php echo urlencode($cat); ?>" class="<?php echo strcasecmp($categorieFiltre, $cat) === 0 ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Message si la catégorie n'existe pas ou ne renvoie rien -->
<?php if ($categorieFiltre !== '' && empty($livresAffiches)): ?>
    <p class="error-msg">Désolé, aucune catégorie ne correspond à « <?php echo htmlspecialchars($categorieFiltre); ?> » ou aucun livre n'est disponible pour cette catégorie.</p>
    <p><a href="catalogue.php" class="btn">Retour à tout le catalogue</a></p>
<?php endif; ?>

<!-- Nombre de livres affichés -->
<p class="nb-livres">Nombre de livres affichés : <strong><?php echo count($livresAffiches); ?></strong></p>

<!-- Affichage de la grille ou du tableau des livres -->
<div class="catalogue-grid">
    <?php foreach ($livresAffiches as $livre): ?>
        <?php echo afficherLivre($livre); ?>
    <?php endforeach; ?>
</div>

<?php
include 'includes/footer.php';
?>