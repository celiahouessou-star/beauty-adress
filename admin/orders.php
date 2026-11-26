<?php
/**
 * Fichier admin/orders.php
 * Liste des commandes
 */

// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT o.*, u.name as user_name, u.email as user_email 
                     FROM orders o 
                     LEFT JOIN users u ON o.user_id = u.id 
                     ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Gestion des Commandes</h1>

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

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <?php if (empty($orders)): ?>
        <div class="p-8 text-center">
            <p class="font-inter text-gray-500">Aucune commande pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="font-inter px-6 py-4 text-sm text-gray-900">#<?= $order['id'] ?></td>
                            <td class="font-inter px-6 py-4 text-sm text-gray-900">
                                <?= htmlspecialchars($order['user_name'] ?? 'N/A') ?><br>
                                <span class="font-inter text-gray-500 text-xs"><?= htmlspecialchars($order['user_email'] ?? '') ?></span>
                            </td>
                            <td class="font-inter px-6 py-4 text-sm font-semibold">
                                <?= number_format((float)$order['total_price'], 2, ',', ' ') ?> €
                            </td>
                            <td class="font-inter px-6 py-4">
                                <span class="font-inter px-2 py-1 text-xs font-semibold rounded-full 
                                    <?= 
                                        $order['status'] == 'annulée' ? 'bg-red-100 text-red-800' :
                                        (in_array($order['status'], ['payée', 'expédiée', 'livrée']) ? 'bg-green-100 text-green-800' : 
                                        ($order['status'] == 'en attente' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) 
                                    ?>">
                                    <?= htmlspecialchars($order['status']) ?>
                                </span>
                            </td>
                            <td class="font-inter px-6 py-4 text-sm text-gray-500">
                                <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                            </td>
                            <td class="font-inter px-6 py-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <a href="order_view.php?id=<?= $order['id'] ?>" 
                                       class="font-inter text-pink-600 hover:text-pink-700">Voir détails</a>
                                    <span class="text-gray-300">|</span>
                                    <!-- Menu déroulant pour changer le statut -->
                                    <form method="POST" action="order_update_status.php" class="inline">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <select name="status" 
                                                onchange="this.form.submit()"
                                                class="font-inter text-xs border border-gray-300 rounded px-2 py-1 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                                            <option value="en attente" <?= $order['status'] == 'en attente' ? 'selected' : '' ?>>En attente</option>
                                            <option value="payée" <?= $order['status'] == 'payée' ? 'selected' : '' ?>>Payée</option>
                                            <option value="expédiée" <?= $order['status'] == 'expédiée' ? 'selected' : '' ?>>Expédiée</option>
                                            <option value="livrée" <?= $order['status'] == 'livrée' ? 'selected' : '' ?>>Livrée</option>
                                            <option value="annulée" <?= $order['status'] == 'annulée' ? 'selected' : '' ?>>Annulée</option>
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

