<?php
/**
 * Fichier includes/admin_param.php
 * Gère la préservation du paramètre admin=1 dans les liens de navigation
 * À inclure dans toutes les pages qui ont besoin de préserver ce paramètre
 */

// Vérification automatique du rôle utilisateur (doit être fait avant)
// pour s'assurer que le rôle dans la session est à jour
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/check_user_role.php';
}

// ============================================
// PRÉSERVATION DU PARAMÈTRE ADMIN DANS LES LIENS
// ============================================
// Si le paramètre admin=1 est présent et que l'utilisateur est admin,
// on le préserve dans tous les liens de navigation
$adminParam = '';
$showAdminBanner = false;

if (isset($_GET['admin']) && $_GET['admin'] == '1' 
    && isset($_SESSION['user_role']) 
    && $_SESSION['user_role'] === 'admin') {
    $adminParam = '?admin=1';
    $showAdminBanner = true;
}
?>

