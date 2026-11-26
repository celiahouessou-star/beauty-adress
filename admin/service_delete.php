<?php
/**
 * Fichier admin/service_delete.php
 * Suppression d'une prestation
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des fichiers nécessaires SANS le header HTML
require_once __DIR__ . '/../includes/check_admin.php';
require_once __DIR__ . '/../includes/db.php';

// Vérification de l'ID
if (!isset($_GET['id'])) {
    $_SESSION['error_message'] = "ID de prestation manquant.";
    header("Location: services.php");
    exit;
}

$id = intval($_GET['id']);

try {
    // Vérification si le service existe
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$service) {
        $_SESSION['error_message'] = "Prestation introuvable.";
    } else {
        // Vérification si des rendez-vous utilisent ce service
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE service = ? OR service = ?");
        $stmtCheck->execute([$service['name'], $service['slug']]);
        $appointmentsCount = $stmtCheck->fetch(PDO::FETCH_ASSOC)['count'];
        
        if ($appointmentsCount > 0) {
            $_SESSION['error_message'] = "Impossible de supprimer cette prestation car elle est utilisée par " . $appointmentsCount . " rendez-vous.";
        } else {
            // Suppression du service
            $stmtDelete = $pdo->prepare("DELETE FROM services WHERE id = ?");
            if ($stmtDelete->execute([$id])) {
                $_SESSION['success_message'] = "Prestation supprimée avec succès !";
            } else {
                $_SESSION['error_message'] = "Erreur lors de la suppression de la prestation.";
            }
        }
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Erreur : " . $e->getMessage();
}

// Redirection vers la liste des services
header("Location: services.php");
exit;

