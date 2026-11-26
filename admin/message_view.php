<?php
/**
 * Fichier admin/message_view.php
 * Affichage détaillé d'un message client
 */

// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

// Récupération de l'ID du message depuis l'URL
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: messages.php");
    exit;
}

// Récupération du message depuis la base de données
// On essaie d'abord la table 'messages', puis 'contact' pour compatibilité
$message = null;

try {
    // Tentative de récupération depuis la table 'messages'
    $stmt = $pdo->query("SHOW TABLES LIKE 'messages'");
    if ($stmt->rowCount() > 0) {
        $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$id]);
        $message = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    error_log("Erreur récupération message : " . $e->getMessage());
}

// Si le message n'a pas été trouvé dans 'messages', on essaie 'contact'
if (!$message) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'contact'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->prepare("SELECT * FROM contact WHERE id = ?");
            $stmt->execute([$id]);
            $message = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        error_log("Erreur récupération message depuis contact : " . $e->getMessage());
    }
}

// Si le message n'existe toujours pas, redirection vers la liste
if (!$message) {
    header("Location: messages.php");
    exit;
}

// Marquer le message comme lu si ce n'est pas déjà fait
if (isset($message['is_read']) && $message['is_read'] == 0) {
    try {
        // On essaie d'abord la table 'messages'
        $stmt = $pdo->query("SHOW TABLES LIKE 'messages'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
            $stmt->execute([$id]);
        }
    } catch (PDOException $e) {
        error_log("Erreur marquage message lu : " . $e->getMessage());
    }
}
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Message #<?= $message['id'] ?></h1>

<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Informations du client -->
    <div class="mb-6 pb-6 border-b border-gray-200">
        <h2 class="font-moragon text-xl font-bold mb-4">Informations du client</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="font-inter text-sm text-gray-500 mb-1">Nom</p>
                <p class="font-inter font-semibold text-gray-900">
                    <?= htmlspecialchars($message['name'] ?? 'N/A') ?>
                </p>
            </div>
            <div>
                <p class="font-inter text-sm text-gray-500 mb-1">Email</p>
                <p class="font-inter font-semibold text-gray-900">
                    <a href="mailto:<?= htmlspecialchars($message['email'] ?? '') ?>" 
                       class="text-pink-600 hover:text-pink-700">
                        <?= htmlspecialchars($message['email'] ?? 'N/A') ?>
                    </a>
                </p>
            </div>
            <div>
                <p class="font-inter text-sm text-gray-500 mb-1">Date d'envoi</p>
                <p class="font-inter font-semibold text-gray-900">
                    <?= isset($message['created_at']) ? date('d/m/Y à H:i', strtotime($message['created_at'])) : 'N/A' ?>
                </p>
            </div>
            <div>
                <p class="font-inter text-sm text-gray-500 mb-1">Statut</p>
                <p class="font-inter">
                    <?php if (isset($message['is_read']) && $message['is_read'] == 0): ?>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-pink-100 text-pink-800">
                            Non lu
                        </span>
                    <?php else: ?>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                            Lu
                        </span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Sujet -->
    <div class="mb-6">
        <h2 class="font-moragon text-xl font-bold mb-4">Sujet</h2>
        <p class="font-inter text-lg text-gray-900">
            <?= htmlspecialchars($message['subject'] ?? 'Sans sujet') ?>
        </p>
    </div>

    <!-- Message -->
    <div class="mb-6">
        <h2 class="font-moragon text-xl font-bold mb-4">Message</h2>
        <div class="font-inter text-gray-700 bg-gray-50 p-4 rounded-lg whitespace-pre-wrap">
            <?= htmlspecialchars($message['message'] ?? 'Aucun message') ?>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex items-center gap-4">
        <a href="messages.php" 
           class="font-inter inline-block px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
            Retour à la liste
        </a>
        <a href="mailto:<?= htmlspecialchars($message['email'] ?? '') ?>?subject=Re: <?= urlencode($message['subject'] ?? '') ?>" 
           class="font-inter inline-block px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
            Répondre par email
        </a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

