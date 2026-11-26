<?php
/**
 * Fichier logout.php
 * Gère la déconnexion de l'utilisateur
 * Détruit la session et redirige vers la page d'accueil
 */

// Démarrage de la session PHP si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// DESTRUCTION DE LA SESSION
// ============================================
// Suppression de toutes les variables de session liées à l'utilisateur
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);
unset($_SESSION['user']); // Au cas où cette variable serait utilisée ailleurs
unset($_SESSION['user_role']); // Suppression du rôle utilisateur

// Suppression des favoris lors de la déconnexion
unset($_SESSION['favorites']);

// Note : On ne détruit pas complètement la session car on veut garder
// le panier pour l'utilisateur suivant (si souhaité)
// Les favoris sont supprimés car ils sont liés au compte utilisateur
// Si vous voulez tout supprimer, utilisez : session_destroy();

// ============================================
// REDIRECTION VERS LA PAGE D'ACCUEIL
// ============================================
// Redirection vers la page d'accueil avec un message de confirmation
$_SESSION['logout_message'] = "Vous avez été déconnecté avec succès. À bientôt !";
header("Location: index.php");
exit;
?>

