<?php
/**
 * Fichier admin/products.php
 * Liste et gestion des produits
 */

// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

// ============================================
// RÉCUPÉRATION DES PRODUITS
// ============================================
// Récupération de tous les produits avec leurs catégories
$stmt = $pdo->query("SELECT p.*, c.name as category_name 
                     FROM products p 
                     LEFT JOIN categories c ON p.category_id = c.id 
                     ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Titre et bouton d'ajout -->
<div class="flex justify-between items-center mb-6">
    <h1 class="font-moragon text-3xl font-bold text-pink-600">Gestion des Produits</h1>
    <a href="product_add.php" 
       class="font-inter px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
        + Ajouter un produit
    </a>
</div>

<!-- Messages de succès/erreur -->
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

<!-- Tableau des produits -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <?php if (empty($products)): ?>
        <div class="p-8 text-center">
            <p class="font-inter text-gray-500 mb-4">Aucun produit pour le moment.</p>
            <a href="product_add.php" 
               class="font-inter inline-block px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
                Ajouter le premier produit
            </a>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($products as $product): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="font-inter px-6 py-4 whitespace-nowrap">
                                <!-- 
                                  Image du produit avec le même style que l'interface client
                                  Chemin relatif depuis admin/ vers assets/img/
                                -->
                                <img src="../assets/img/<?= htmlspecialchars($product['image']) ?>" 
                                     alt="<?= htmlspecialchars($product['name']) ?>"
                                     class="w-20 h-20 object-cover rounded-md"
                                     onerror="this.src='../assets/img/default.jpg'; this.onerror=null;">
                            </td>
                            <td class="font-inter px-6 py-4">
                                <div class="font-inter text-sm font-medium text-gray-900">
                                    <?= htmlspecialchars($product['name']) ?>
                                </div>
                                <div class="font-inter text-sm text-gray-500 truncate max-w-xs">
                                    <?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...
                                </div>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= htmlspecialchars($product['category_name'] ?? 'Sans catégorie') ?>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                <?= number_format((float)$product['price'], 2, ',', ' ') ?> €
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= (int)$product['stock'] ?>
                            </td>
                            <td class="font-inter px-6 py-4 whitespace-nowrap text-sm">
                                <a href="product_edit.php?id=<?= $product['id'] ?>" 
                                   class="font-inter text-blue-600 hover:text-blue-800 mr-4">
                                    Modifier
                                </a>
                                <a href="product_delete.php?id=<?= $product['id'] ?>" 
                                   class="font-inter text-red-600 hover:text-red-800"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                    Supprimer
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

