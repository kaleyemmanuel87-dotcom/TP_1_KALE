<?php
// detail.php : Affichage détaillé d'un livre
require_once 'data/livres.php';
require_once 'includes/fonctions.php';

// Récupération et validation de l'ID dans l'URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$livre = trouverLivreParId($livres, $id);

include 'includes/header.php';
?>

<div class="detail-container">
    <?php if ($livre === null): ?>
        <h2>Ouvrage introuvable</h2>
        <p class="error-msg">L'identifiant du livre est absent, invalide ou l'ouvrage n'existe pas dans notre catalogue.</p>
        <p><a href="catalogue.php" class="btn">← Retour au catalogue</a></p>
    <?php else: ?>
        <h2>Détails de l'ouvrage</h2>
        <div class="livre-fiche">
            <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
            <p><strong>Auteur :</strong> <?php echo htmlspecialchars($livre['auteur']); ?></p>
            <p><strong>Année de publication :</strong> <?php echo (int)$livre['annee']; ?></p>
            <p><strong>Catégorie :</strong> <?php echo htmlspecialchars($livre['categorie']); ?></p>
            <p><strong>Prix :</strong> <?php echo number_format($livre['prix'], 2, ',', ' '); ?> €</p>
            <p><strong>Disponibilité :</strong> 
                <?php if ($livre['disponible']): ?>
                    <span class="badge disponible">Disponible en rayon</span>
                <?php else: ?>
                    <span class="badge indisponible">Emprunté / Indisponible</span>
                <?php endif; ?>
            </p>
        </div>
        <p style="margin-top: 20px;">
            <a href="catalogue.php" class="btn">← Retour au catalogue</a>
        </p>
    <?php endif; ?>
</div>

<?php
include 'includes/footer.php';
?>