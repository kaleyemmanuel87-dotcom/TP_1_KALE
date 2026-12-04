<?php
// includes/fonctions.php : Fonctions utilitaires de la Médiathèque

/**
 * Affiche un livre sous forme de chaîne HTML (ou retourne ses détails)
 */
function afficherLivre(array $livre): string {
    $statut = $livre['disponible'] ? '<span class="badge disponible">Disponible</span>' : '<span class="badge indisponible">Indisponible</span>';
    $prix = number_format($livre['prix'], 2, ',', ' ');
    
    return '<div class="livre-card">' .
        '<h3>' . htmlspecialchars($livre['titre']) . '</h3>' .
        '<p><strong>Auteur :</strong> ' . htmlspecialchars($livre['auteur']) . '</p>' .
        '<p><strong>Année :</strong> ' . (int)$livre['annee'] . '</p>' .
        '<p><strong>Catégorie :</strong> ' . htmlspecialchars($livre['categorie']) . '</p>' .
        '<p><strong>Prix :</strong> ' . $prix . ' €</p>' .
        '<p>' . $statut . '</p>' .
        '<p><a href="detail.php?id=' . (int)$livre['id'] . '" class="btn">Voir les détails</a></p>' .
        '</div>';
}

/**
 * Filtre le tableau des livres par catégorie
 */
function filtrerParCategorie(array $livres, string $categorie): array {
    if (empty(trim($categorie))) {
        return $livres;
    }
    
    $resultat = [];
    $categorieCible = mb_strtolower(trim($categorie));
    
    foreach ($livres as $livre) {
        if (mb_strtolower(trim($livre['categorie'])) === $categorieCible) {
            $resultat[] = $livre;
        }
    }
    
    return $resultat;
}

/**
 * Trouve un livre par son identifiant unique
 */
function trouverLivreParId(array $livres, int $id): ?array {
    foreach ($livres as $livre) {
        if ((int)$livre['id'] === $id) {
            return $livre;
        }
    }
    return null;
}

/**
 * Compte le nombre total de livres disponibles
 */
function compterLivresDisponibles(array $livres): int {
    $compteur = 0;
    foreach ($livres as $livre) {
        if (!empty($livre['disponible'])) {
            $compteur++;
        }
    }
    return $compteur;
}