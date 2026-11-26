<?php
require_once '../../includes/check_admin.php';
require_once '../../includes/db.php';

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
if ($stmt->execute([$id])) {
    $_SESSION['success_message'] = "Catégorie supprimée avec succès !";
} else {
    $_SESSION['error_message'] = "Erreur lors de la suppression.";
}
header("Location: categories.php");
exit;

