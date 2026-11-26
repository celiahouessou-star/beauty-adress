<?php
/**
 * Fichier admin/messages.php
 * Gestion des messages clients
 * Note: Si une table 'contact' ou 'messages' existe, elle sera utilisée
 * Sinon, cette page affiche un message indiquant qu'aucun système de messages n'est configuré
 */

// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

// ============================================
// RÉCUPÉRATION DES MESSAGES DEPUIS LA BASE DE DONNÉES
// ============================================
// On essaie de récupérer les messages depuis la table 'messages' (priorité)
// ou depuis la table 'contact' (pour compatibilité)
$messages = [];

try {
    // Tentative de récupération depuis la table 'messages' (table principale)
    $stmt = $pdo->query("SHOW TABLES LIKE 'messages'");
    if ($stmt->rowCount() > 0) {
        // Récupération de tous les messages triés par date (plus récents en premier)
        $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
        $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    // Table n'existe pas, on essaie la table 'contact'
    error_log("Table 'messages' non trouvée : " . $e->getMessage());
}

// Si la table 'messages' n'existe pas, on essaie la table 'contact' (compatibilité)
if (empty($messages)) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE 'contact'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->query("SELECT * FROM contact ORDER BY created_at DESC");
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        // Aucune table de messages trouvée
        error_log("Table 'contact' non trouvée : " . $e->getMessage());
    }
}
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Messages des Clients</h1>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 font-inter">
        <?= htmlspecialchars($_SESSION['success_message']) ?>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 font-inter">
        <?= htmlspecialchars($_SESSION['error_message']) ?>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<?php if (empty($messages)): ?>
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <p class="font-inter text-gray-500 mb-4">
            Aucun message pour le moment ou système de messages non configuré.
        </p>
        <p class="font-inter text-sm text-gray-400">
            Pour activer cette fonctionnalité, créez une table 'contact' ou 'messages' dans votre base de données 
            avec les champs : id, name, email, subject, message, created_at.
        </p>
    </div>
<?php else: ?>
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sujet</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Message</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($messages as $message): ?>
                        <tr class="<?= isset($message['is_read']) && $message['is_read'] == 0 ? 'bg-pink-50' : '' ?>">
                            <!-- Statut (lu/non lu) -->
                            <td class="font-inter px-6 py-4 text-sm">
                                <?php if (isset($message['is_read']) && $message['is_read'] == 0): ?>
                                    <span class="font-inter px-2 py-1 text-xs font-semibold rounded-full bg-pink-100 text-pink-800">
                                        Non lu
                                    </span>
                                <?php else: ?>
                                    <span class="font-inter px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Lu
                                    </span>
                                <?php endif; ?>
                            </td>
                            <!-- Nom -->
                            <td class="font-inter px-6 py-4 text-sm text-gray-900">
                                <?= htmlspecialchars($message['name'] ?? 'N/A') ?>
                            </td>
                            <!-- Email -->
                            <td class="font-inter px-6 py-4 text-sm text-gray-500">
                                <a href="mailto:<?= htmlspecialchars($message['email'] ?? '') ?>" 
                                   class="text-pink-600 hover:text-pink-700">
                                    <?= htmlspecialchars($message['email'] ?? 'N/A') ?>
                                </a>
                            </td>
                            <!-- Sujet -->
                            <td class="font-inter px-6 py-4 text-sm text-gray-900">
                                <?= htmlspecialchars($message['subject'] ?? 'Sans sujet') ?>
                            </td>
                            <!-- Message (tronqué) -->
                            <td class="font-inter px-6 py-4 text-sm text-gray-500 max-w-xs truncate" title="<?= htmlspecialchars($message['message'] ?? '') ?>">
                                <?= htmlspecialchars(substr($message['message'] ?? '', 0, 100)) ?>
                                <?= strlen($message['message'] ?? '') > 100 ? '...' : '' ?>
                            </td>
                            <!-- Date -->
                            <td class="font-inter px-6 py-4 text-sm text-gray-500">
                                <?= isset($message['created_at']) ? date('d/m/Y H:i', strtotime($message['created_at'])) : 'N/A' ?>
                            </td>
                            <!-- Actions -->
                            <td class="font-inter px-6 py-4 text-sm">
                                <a href="message_view.php?id=<?= $message['id'] ?>" 
                                   class="font-inter text-pink-600 hover:text-pink-700 mr-3">
                                    Voir
                                </a>
                                <?php if (isset($message['is_read']) && $message['is_read'] == 0): ?>
                                    <a href="message_mark_read.php?id=<?= $message['id'] ?>" 
                                       class="font-inter text-gray-600 hover:text-gray-700">
                                        Marquer lu
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

