<?php
/**
 * Fichier admin/message_mark_read.php
 * Marquer un message comme lu
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des fichiers nécessaires SANS le header HTML
require_once __DIR__ . '/../includes/check_admin.php';
require_once __DIR__ . '/../includes/db.php';

// Vérification des paramètres
if (!isset($_GET['id'])) {
    header("Location: messages.php");
    exit;
}

$messageId = intval($_GET['id']);

if ($messageId <= 0) {
    header("Location: messages.php");
    exit;
}

try {
    // Vérification que la table 'messages' existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'messages'");
    if ($stmt->rowCount() > 0) {
        // Vérification que le message existe
        $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$messageId]);
        $message = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($message) {
            // Mise à jour du statut "lu"
            $stmtUpdate = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
            $stmtUpdate->execute([$messageId]);
            $_SESSION['success_message'] = "Message marqué comme lu.";
        } else {
            $_SESSION['error_message'] = "Message introuvable.";
        }
    } else {
        $_SESSION['error_message'] = "Table 'messages' non trouvée.";
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "Erreur : " . $e->getMessage();
    error_log("Erreur marquage message lu : " . $e->getMessage());
}

// Redirection vers la liste des messages
header("Location: messages.php");
exit;

