<?php
/**
 * Fichier admin/order_update_status.php
 * Mise à jour du statut d'une commande
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des fichiers nécessaires SANS le header HTML
require_once __DIR__ . '/../includes/check_admin.php';
require_once __DIR__ . '/../includes/db.php';

// Vérification des paramètres
if (!isset($_POST['order_id']) || !isset($_POST['status'])) {
    $_SESSION['error_message'] = "Paramètres manquants.";
    header("Location: orders.php");
    exit;
}

$orderId = intval($_POST['order_id']);
$status = trim($_POST['status']);

// Validation du statut (liste des statuts autorisés)
$allowedStatuses = ['en attente', 'payée', 'expédiée', 'livrée', 'annulée'];
if (!in_array($status, $allowedStatuses)) {
    $_SESSION['error_message'] = "Statut invalide.";
    header("Location: orders.php");
    exit;
}

try {
    // Vérification que la commande existe
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        $_SESSION['error_message'] = "Commande introuvable.";
        header("Location: orders.php");
        exit;
    }
    
    // Mise à jour du statut
    $stmtUpdate = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    
    if ($stmtUpdate->execute([$status, $orderId])) {
        $_SESSION['success_message'] = "Statut de la commande #" . $orderId . " mis à jour avec succès !";
    } else {
        $_SESSION['error_message'] = "Erreur lors de la mise à jour du statut.";
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Erreur : " . $e->getMessage();
    error_log("Erreur mise à jour statut commande : " . $e->getMessage());
}

// Redirection : si on vient de order_view.php, on y retourne, sinon on va vers orders.php
$redirectUrl = 'orders.php';
if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'order_view.php') !== false) {
    $redirectUrl = 'order_view.php?id=' . $orderId;
}

header("Location: " . $redirectUrl);
exit;

