<?php
// apropos.php : Page de présentation
include 'includes/header.php';
?>

<div class="apropos-container">
    <h2>À propos de la Médiathèque IPNET</h2>
    <p>La médiathèque de l'institut IPNET est un espace de ressources documentaires et technologiques destiné aux étudiants et au corps professoral. Elle propose une large sélection d'ouvrages spécialisés en développement web, intelligence artificielle, réseaux et culture générale.</p>
    
    <div class="date-box">
        <p>📅 <strong>Date du jour :</strong> 
            <?php 
            // Configuration de la locale en français pour la date
            setlocale(LC_TIME, 'fr_FR.UTF-8', 'fra');
            echo date('d / m / Y'); 
            ?>
        </p>
    </div>
</div>

<?php
include 'includes/footer.php';
?>