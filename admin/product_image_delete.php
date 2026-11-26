<?php
/**
 * Fichier admin/product_image_delete.php
 * Suppression d'une image supplémentaire d'un produit
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des fichiers nécessaires SANS le header HTML
require_once __DIR__ . '/../includes/check_admin.php';
require_once __DIR__ . '/../includes/db.php';

// Vérification des paramètres
if (!isset($_GET['product_id']) || !isset($_GET['image_id'])) {
    $_SESSION['error_message'] = "Paramètres manquants.";
    header("Location: products.php");
    exit;
}

$productId = intval($_GET['product_id']);
$imageId = intval($_GET['image_id']);

try {
    // Récupération de l'image à supprimer
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE id = ? AND product_id = ?");
    $stmt->execute([$imageId, $productId]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($image) {
        // Suppression du fichier physique
        $imagePath = __DIR__ . '/../' . $image['image_path'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        // Suppression de l'enregistrement en base de données
        $stmtDelete = $pdo->prepare("DELETE FROM product_images WHERE id = ?");
        $stmtDelete->execute([$imageId]);
        
        $_SESSION['success_message'] = "Image supprimée avec succès !";
    } else {
        $_SESSION['error_message'] = "Image introuvable.";
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Erreur lors de la suppression de l'image.";
}

// Redirection vers la page d'édition du produit
header("Location: product_edit.php?id=" . $productId);
exit;

