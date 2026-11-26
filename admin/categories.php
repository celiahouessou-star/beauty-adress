<?php
/**
 * Fichier admin/categories.php
 * Liste et gestion des catégories
 */

// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

// Récupération des catégories avec le nombre de produits
$stmt = $pdo->query("SELECT c.*, COUNT(p.id) as product_count 
                     FROM categories c 
                     LEFT JOIN products p ON c.id = p.category_id 
                     GROUP BY c.id 
                     ORDER BY c.name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="font-moragon text-3xl font-bold text-pink-600">Gestion des Catégories</h1>
    <a href="category_add.php" 
       class="font-inter px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
        + Ajouter une catégorie
    </a>
</div>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 font-inter">
        <?= htmlspecialchars($_SESSION['success_message']) ?>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <?php if (empty($categories)): ?>
        <div class="p-8 text-center">
            <p class="font-inter text-gray-500 mb-4">Aucune catégorie pour le moment.</p>
            <a href="category_add.php" 
               class="font-inter inline-block px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
                Ajouter la première catégorie
            </a>
        </div>
    <?php else: ?>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produits</th>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td class="font-inter px-6 py-4 text-sm font-medium text-gray-900">
                            <?= htmlspecialchars($category['name']) ?>
                        </td>
                        <td class="font-inter px-6 py-4 text-sm text-gray-500">
                            <?= htmlspecialchars(substr($category['description'] ?? '', 0, 100)) ?>
                        </td>
                        <td class="font-inter px-6 py-4 text-sm text-gray-500">
                            <?= (int)$category['product_count'] ?>
                        </td>
                        <td class="font-inter px-6 py-4 text-sm">
                            <a href="category_edit.php?id=<?= $category['id'] ?>" 
                               class="font-inter text-blue-600 hover:text-blue-800 mr-4">Modifier</a>
                            <a href="category_delete.php?id=<?= $category['id'] ?>" 
                               class="font-inter text-red-600 hover:text-red-800"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

