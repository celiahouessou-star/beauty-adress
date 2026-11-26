<?php
/**
 * Fichier add_favorite.php
 * Gère l'ajout/retrait de produits aux favoris
 * IMPORTANT : Nécessite que l'utilisateur soit connecté
 */

// Démarrage de la session PHP
session_start();

// ============================================
// VALIDATION DE L'ID DU PRODUIT
// ============================================
// Récupération et validation de l'ID du produit depuis l'URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Si l'ID n'est pas valide, redirection vers la page produits
if (!$id) {
    header("Location: produits.php");
    exit;
}

// ============================================
// VÉRIFICATION DE LA CONNEXION UTILISATEUR
// ============================================
// Vérification si l'utilisateur est connecté
// $_SESSION['user_id'] est défini lors de la connexion (voir login.php)
if (!isset($_SESSION['user_id'])) {
    // Si l'utilisateur n'est pas connecté, on sauvegarde l'ID du produit à ajouter
    // Il sera ajouté automatiquement après la connexion
    $_SESSION['pending_favorite_id'] = $id;
    
    // On stocke l'URL de la page précédente pour y revenir après connexion
    $_SESSION['redirect_after_login'] = $_SERVER['HTTP_REFERER'] ?? "produits.php";
    $_SESSION['login_message'] = "Veuillez vous connecter ou créer un compte pour ajouter des produits à vos favoris.";
    header("Location: login.php");
    exit;
}

// ============================================
// INITIALISATION DU TABLEAU DES FAVORIS
// ============================================
// Si le tableau des favoris n'existe pas dans la session, on le crée
if (!isset($_SESSION['favorites'])) {
    $_SESSION['favorites'] = [];
}

// ============================================
// AJOUT/SUPPRESSION DU PRODUIT DES FAVORIS
// ============================================
// Toggle : si le produit est déjà en favoris -> on le retire, sinon on l'ajoute
$wasFavorite = isset($_SESSION['favorites'][$id]);
if ($wasFavorite) {
    // Le produit est déjà en favoris, on le retire
    unset($_SESSION['favorites'][$id]);
    $isFavorite = false;
} else {
    // Le produit n'est pas en favoris, on l'ajoute
    $_SESSION['favorites'][$id] = true;
    $isFavorite = true;
}

// Comptage des favoris pour la réponse
$favoritesCount = count($_SESSION['favorites']);

// ============================================
// RÉPONSE AJAX OU REDIRECTION
// ============================================
// Si c'est une requête AJAX (détectée par le header X-Requested-With)
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    // Retourner une réponse JSON
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'isFavorite' => $isFavorite,
        'favoritesCount' => $favoritesCount,
        'message' => $isFavorite ? 'Produit ajouté aux favoris' : 'Produit retiré des favoris'
    ]);
    exit;
}

// Sinon, redirection normale (pour les cas où JavaScript n'est pas disponible)
header("Location: " . ($_SERVER['HTTP_REFERER'] ?? "produits.php"));
exit;

