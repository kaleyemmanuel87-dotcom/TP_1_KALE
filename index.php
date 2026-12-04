<?php
// Inclusion des données et des fonctions
require_once 'data/livres.php';
require_once 'includes/fonctions.php';

// Calcul du nombre de livres disponibles
$totalDisponibles = compterLivresDisponibles($livres);
$totalLivres = count($livres);

// Inclusion du header
include 'includes/header.php';
?>

<div class="hero">
    <h2>Bienvenue à la Médiathèque IPNET</h2>
    <p>Découvrez notre collection d'ouvrages spécialisés en informatique, programmation, sciences et littérature.</p>
    
    <div class="stats-box">
        <p>📖 Nombre total d'ouvrages dans le catalogue : <strong><?php echo $totalLivres; ?></strong></p>
        <p>✅ Ouvrages actuellement disponibles : <strong><?php echo $totalDisponibles; ?></strong></p>
    </div>

    <p style="margin-top: 30px;">
        <a href="catalogue.php" class="btn-primary">📖 Explorer le catalogue complet</a>
    </p>
</div>

<?php
// Inclusion du footer
include 'includes/footer.php';
?>