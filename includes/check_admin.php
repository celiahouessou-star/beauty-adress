<?php
/**
 * Fichier check_admin.php
 * Vérifie si l'utilisateur connecté est un administrateur
 * Redirige vers login.php si l'utilisateur n'est pas admin
 */

// Démarrage de la session PHP si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// VÉRIFICATION AUTOMATIQUE DU RÔLE UTILISATEUR
// ============================================
// Vérifie si le rôle a changé dans la base de données et met à jour la session
require_once __DIR__ . '/check_user_role.php';

// ============================================
// VÉRIFICATION DE LA CONNEXION
// ============================================
// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    $_SESSION['login_message'] = "Veuillez vous connecter pour accéder à l'interface d'administration.";
    // Détermination du chemin relatif selon l'emplacement du fichier
    $redirectPath = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../../login.php' : '../login.php';
    header("Location: " . $redirectPath);
    exit;
}

// ============================================
// VÉRIFICATION DU RÔLE ADMINISTRATEUR
// ============================================
// Vérification si l'utilisateur a le rôle admin
// $_SESSION['user_role'] est défini lors de la connexion (voir login.php)
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    // Si l'utilisateur n'est pas admin, redirection vers la page d'accueil
    $_SESSION['error_message'] = "Accès refusé. Vous devez être administrateur pour accéder à cette page.";
    // Détermination du chemin relatif selon l'emplacement du fichier
    $redirectPath = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../../index.php' : '../index.php';
    header("Location: " . $redirectPath);
    exit;
}

// L'utilisateur est bien connecté et est administrateur
// Le script peut continuer
?>

