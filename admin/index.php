<?php
/**
 * Fichier admin/index.php
 * Dashboard principal de l'interface d'administration
 * Affiche les statistiques et un aperçu général du site
 */

// Inclusion du header admin (qui vérifie aussi les droits admin et inclut la connexion à la base de données)
require_once 'includes/header.php';

// ============================================
// RÉCUPÉRATION DES STATISTIQUES
// ============================================

// Nombre total de produits
$stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
$totalProducts = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Nombre total de catégories
$stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
$totalCategories = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Nombre total de commandes
$stmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
$totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Nombre total de rendez-vous
$stmt = $pdo->query("SELECT COUNT(*) as total FROM appointments");
$totalAppointments = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Nombre total d'utilisateurs
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Chiffre d'affaires total (somme de toutes les commandes sauf annulées)
// La colonne s'appelle 'total_price' et non 'total_amount'
// On exclut les commandes annulées du calcul du CA
$stmt = $pdo->query("SELECT SUM(total_price) as total FROM orders WHERE status != 'annulée'");
$totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Chiffre d'affaires confirmé (uniquement les commandes payées, expédiées ou livrées)
// Pour information : CA réellement encaissé (hors commandes annulées)
$stmt = $pdo->query("SELECT SUM(total_price) as total FROM orders WHERE status IN ('payée', 'expédiée', 'livrée')");
$confirmedRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Commandes récentes (5 dernières)
$stmt = $pdo->query("SELECT o.*, u.name as user_name, u.email as user_email 
                     FROM orders o 
                     LEFT JOIN users u ON o.user_id = u.id 
                     ORDER BY o.created_at DESC 
                     LIMIT 5");
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Rendez-vous récents (5 derniers)
$stmt = $pdo->query("SELECT * FROM appointments 
                     ORDER BY appointment_date DESC, appointment_time DESC 
                     LIMIT 5");
$recentAppointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Titre de la page -->
<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-8">Dashboard</h1>

<!-- Cartes de statistiques -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    
    <!-- Carte : Produits -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-pink-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-inter text-gray-600 text-sm mb-1">Produits</p>
                <p class="font-inter text-3xl font-bold text-gray-800"><?= $totalProducts ?></p>
            </div>
            <div class="bg-pink-100 rounded-full p-4">
                <span class="text-3xl">📦</span>
            </div>
        </div>
        <a href="products.php" class="font-inter text-pink-600 hover:text-pink-700 text-sm mt-4 inline-block">
            Gérer les produits →
        </a>
    </div>
    
    <!-- Carte : Catégories -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-inter text-gray-600 text-sm mb-1">Catégories</p>
                <p class="font-inter text-3xl font-bold text-gray-800"><?= $totalCategories ?></p>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <span class="text-3xl">🏷️</span>
            </div>
        </div>
        <a href="categories.php" class="font-inter text-blue-600 hover:text-blue-700 text-sm mt-4 inline-block">
            Gérer les catégories →
        </a>
    </div>
    
    <!-- Carte : Commandes -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-inter text-gray-600 text-sm mb-1">Commandes</p>
                <p class="font-inter text-3xl font-bold text-gray-800"><?= $totalOrders ?></p>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <span class="text-3xl">🛒</span>
            </div>
        </div>
        <a href="orders.php" class="font-inter text-green-600 hover:text-green-700 text-sm mt-4 inline-block">
            Voir les commandes →
        </a>
    </div>
    
    <!-- Carte : Rendez-vous -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-inter text-gray-600 text-sm mb-1">Rendez-vous</p>
                <p class="font-inter text-3xl font-bold text-gray-800"><?= $totalAppointments ?></p>
            </div>
            <div class="bg-purple-100 rounded-full p-4">
                <span class="text-3xl">📅</span>
            </div>
        </div>
        <a href="appointments.php" class="font-inter text-purple-600 hover:text-purple-700 text-sm mt-4 inline-block">
            Voir les rendez-vous →
        </a>
    </div>
    
    <!-- Carte : Utilisateurs -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-inter text-gray-600 text-sm mb-1">Utilisateurs</p>
                <p class="font-inter text-3xl font-bold text-gray-800"><?= $totalUsers ?></p>
            </div>
            <div class="bg-yellow-100 rounded-full p-4">
                <span class="text-3xl">👥</span>
            </div>
        </div>
    </div>
    
    <!-- Carte : Chiffre d'affaires -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="font-inter text-gray-600 text-sm mb-1">Chiffre d'affaires total</p>
                <p class="font-inter text-3xl font-bold text-gray-800">
                    <?= number_format((float)$totalRevenue, 2, ',', ' ') ?> €
                </p>
                <?php if ($confirmedRevenue < $totalRevenue): ?>
                    <p class="font-inter text-xs text-gray-500 mt-1">
                        Dont <?= number_format((float)$confirmedRevenue, 2, ',', ' ') ?> € confirmé
                    </p>
                <?php endif; ?>
            </div>
            <div class="bg-indigo-100 rounded-full p-4">
                <span class="text-3xl">💰</span>
            </div>
        </div>
    </div>
    
</div>

<!-- Section : Commandes récentes -->
<div class="bg-white rounded-lg shadow-md p-6 mb-8">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-moragon text-2xl font-bold text-gray-800">Commandes récentes</h2>
        <a href="orders.php" class="font-inter text-pink-600 hover:text-pink-700 text-sm">
            Voir toutes →
        </a>
    </div>
    
    <?php if (empty($recentOrders)): ?>
        <p class="font-inter text-gray-500 text-center py-8">Aucune commande pour le moment.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                #<?= htmlspecialchars($order['id']) ?>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= htmlspecialchars($order['user_name'] ?? 'N/A') ?><br>
                                <span class="font-inter text-gray-500 text-xs"><?= htmlspecialchars($order['user_email'] ?? '') ?></span>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                <?= number_format((float)$order['total_price'], 2, ',', ' ') ?> €
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap">
                                <span class="font-inter px-2 py-1 text-xs font-semibold rounded-full 
                                    <?= in_array($order['status'], ['payée', 'expédiée', 'livrée']) ? 'bg-green-100 text-green-800' : 
                                        ($order['status'] == 'en attente' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') ?>">
                                    <?= htmlspecialchars($order['status']) ?>
                                </span>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm">
                                <a href="order_view.php?id=<?= $order['id'] ?>" 
                                   class="font-inter text-pink-600 hover:text-pink-700">
                                    Voir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Section : Rendez-vous récents -->
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-moragon text-2xl font-bold text-gray-800">Rendez-vous récents</h2>
        <a href="appointments.php" class="font-inter text-pink-600 hover:text-pink-700 text-sm">
            Voir tous →
        </a>
    </div>
    
    <?php if (empty($recentAppointments)): ?>
        <p class="font-inter text-gray-500 text-center py-8">Aucun rendez-vous pour le moment.</p>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Heure</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($recentAppointments as $appointment): ?>
                        <tr>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= htmlspecialchars($appointment['service']) ?>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                <?= htmlspecialchars($appointment['client_name']) ?><br>
                                <span class="font-inter text-gray-500 text-xs"><?= htmlspecialchars($appointment['email']) ?></span>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= date('d/m/Y', strtotime($appointment['appointment_date'])) ?>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= date('H:i', strtotime($appointment['appointment_time'])) ?>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= htmlspecialchars($appointment['phone']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

