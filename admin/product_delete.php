<?php
/**
 * Fichier admin/product_delete.php
 * Suppression d'un produit
 */

// Vérification admin (sans afficher le header)
require_once '../../includes/check_admin.php';
require_once '../../includes/db.php';

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de l'ID
if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "ID de produit manquant.";
    header("Location: products.php");
    exit;
}

$id = intval($_GET['id']);

// Récupération du produit pour obtenir le nom de l'image
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    $_SESSION['error_message'] = "Produit introuvable.";
    header("Location: products.php");
    exit;
}

// Suppression de l'image si elle existe
// Utilisation de __DIR__ pour un chemin absolu fiable
if (!empty($product['image']) && file_exists(__DIR__ . '/../assets/img/' . $product['image'])) {
    unlink(__DIR__ . '/../assets/img/' . $product['image']);
}

// Suppression du produit
$stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
if ($stmt->execute([$id])) {
    $_SESSION['success_message'] = "Produit supprimé avec succès !";
} else {
    $_SESSION['error_message'] = "Erreur lors de la suppression du produit.";
}

header("Location: products.php");
exit;

