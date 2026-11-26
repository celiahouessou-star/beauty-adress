<?php
/**
 * Fichier admin/product_edit.php
 * Formulaire de modification d'un produit existant
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des fichiers nécessaires SANS le header HTML
// (pour pouvoir faire des redirections avant d'envoyer du HTML)
require_once __DIR__ . '/../includes/check_admin.php';
require_once __DIR__ . '/../includes/db.php';

// Vérification de l'ID
if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = intval($_GET['id']);

// Récupération du produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    $_SESSION['error_message'] = "Produit introuvable.";
    header("Location: products.php");
    exit;
}

// ============================================
// TRAITEMENT DU FORMULAIRE
// ============================================
// IMPORTANT : Ce traitement doit se faire AVANT l'inclusion du header
// pour pouvoir faire des redirections sans erreur "headers already sent"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    
    // Gestion de l'upload de l'image (si une nouvelle image est fournie)
    $imageName = $product['image']; // Garde l'ancienne image par défaut
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if (in_array($extension, $allowed)) {
            $imageName = uniqid() . '.' . $extension;
            // Chemin absolu vers le dossier assets/img/ pour l'upload
            $uploadPath = __DIR__ . '/../assets/img/' . $imageName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // Suppression de l'ancienne image si elle existe
                if (!empty($product['image']) && file_exists(__DIR__ . '/../assets/img/' . $product['image'])) {
                    unlink(__DIR__ . '/../assets/img/' . $product['image']);
                }
            } else {
                $_SESSION['error_message'] = "Erreur lors de l'upload de l'image.";
                $imageName = $product['image']; // Garde l'ancienne image en cas d'erreur
            }
        } else {
            $_SESSION['error_message'] = "Format d'image non autorisé.";
        }
    }
    
    // Mise à jour du produit
    // Note : La colonne 'usage' n'existe pas dans la table products, elle a été supprimée
    if (empty($_SESSION['error_message'])) {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, 
                               category_id = ?, image = ? WHERE id = ?");
        
        if ($stmt->execute([$name, $description, $price, $stock, $category_id, $imageName, $id])) {
            // Traitement des images supplémentaires
            if (isset($_FILES['additional_images']) && !empty($_FILES['additional_images']['name'][0])) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $uploadDir = __DIR__ . '/../assets/img/';
                
                // Récupération du nombre d'images existantes pour déterminer l'ordre
                try {
                    $stmtCount = $pdo->prepare("SELECT COUNT(*) as count FROM product_images WHERE product_id = ?");
                    $stmtCount->execute([$id]);
                    $countResult = $stmtCount->fetch(PDO::FETCH_ASSOC);
                    $displayOrder = $countResult ? (int)$countResult['count'] : 0;
                } catch (PDOException $e) {
                    $displayOrder = 0;
                }
                
                // Traitement de chaque image uploadée
                foreach ($_FILES['additional_images']['name'] as $key => $fileName) {
                    if ($_FILES['additional_images']['error'][$key] == 0) {
                        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                        
                        if (in_array($extension, $allowed)) {
                            $newImageName = uniqid() . '_' . time() . '.' . $extension;
                            $uploadPath = $uploadDir . $newImageName;
                            
                            if (move_uploaded_file($_FILES['additional_images']['tmp_name'][$key], $uploadPath)) {
                                // Insertion dans la table product_images
                                try {
                                    $stmtImg = $pdo->prepare("INSERT INTO product_images (product_id, image_path, display_order) VALUES (?, ?, ?)");
                                    $imagePath = 'assets/img/' . $newImageName;
                                    $stmtImg->execute([$id, $imagePath, $displayOrder]);
                                    $displayOrder++;
                                } catch (PDOException $e) {
                                    // Si la table n'existe pas encore, on continue sans erreur
                                }
                            }
                        }
                    }
                }
            }
            
            $_SESSION['success_message'] = "Produit modifié avec succès !";
            header("Location: products.php");
            exit;
        } else {
            $_SESSION['error_message'] = "Erreur lors de la modification du produit.";
        }
    }
}

// Inclusion du header admin MAINTENANT (après toutes les redirections possibles)
// Le header contient le HTML, donc on l'inclut seulement après avoir traité le formulaire
require_once 'includes/header.php';

// Récupération des catégories pour le select
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération des images supplémentaires du produit
// Vérification si la table product_images existe
$additionalImages = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY display_order ASC, id ASC");
    $stmt->execute([$id]);
    $additionalImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si la table n'existe pas encore, on continue sans erreur
    $additionalImages = [];
}
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Modifier le produit</h1>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 font-inter">
        <?= htmlspecialchars($_SESSION['error_message']) ?>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-md p-6">
    <div class="space-y-6">
        
        <!-- Nom du produit -->
        <div>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Nom du produit *
            </label>
            <input type="text" name="name" required
                   class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                   value="<?= htmlspecialchars($product['name']) ?>">
        </div>
        
        <!-- Description -->
        <div>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Description *
            </label>
            <textarea name="description" required rows="5"
                      class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        
        <!-- Prix et Stock -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                    Prix (€) *
                </label>
                <input type="number" name="price" step="0.01" min="0" required
                       class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                       value="<?= htmlspecialchars($product['price']) ?>">
            </div>
            <div>
                <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                    Stock *
                </label>
                <input type="number" name="stock" min="0" required
                       class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                       value="<?= htmlspecialchars($product['stock']) ?>">
            </div>
        </div>
        
        <!-- Catégorie -->
        <div>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Catégorie
            </label>
            <select name="category_id"
                    class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                <option value="">Sans catégorie</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" 
                            <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <!-- Image actuelle -->
        <div>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Image actuelle
            </label>
            <?php if (!empty($product['image'])): ?>
                <!-- 
                  Image actuelle du produit avec le même style que l'interface client
                  Affichage plus grand pour la prévisualisation dans le formulaire
                  Chemin relatif depuis admin/ vers assets/img/
                -->
                <img src="../assets/img/<?= htmlspecialchars($product['image']) ?>" 
                     alt="Image actuelle" 
                     class="w-32 h-32 object-cover rounded-md mb-2 shadow-sm"
                     onerror="this.src='../assets/img/default.jpg'; this.onerror=null;">
            <?php endif; ?>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Nouvelle image (laisser vide pour garder l'actuelle)
            </label>
            <input type="file" name="image" accept="image/*"
                   class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
            <p class="font-inter text-xs text-gray-500 mt-1">Formats acceptés : JPG, PNG, GIF, WEBP</p>
        </div>
        
        <!-- Images supplémentaires -->
        <div>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Images supplémentaires
            </label>
            
            <!-- Affichage des images existantes -->
            <?php if (!empty($additionalImages)): ?>
                <div class="mb-4 grid grid-cols-4 gap-4">
                    <?php foreach ($additionalImages as $img): ?>
                        <div class="relative group">
                            <img src="../assets/img/<?= htmlspecialchars(basename($img['image_path'])) ?>" 
                                 alt="Image supplémentaire" 
                                 class="w-full h-24 object-cover rounded-md shadow-sm"
                                 onerror="this.src='../assets/img/default.jpg'; this.onerror=null;">
                            <a href="product_image_delete.php?product_id=<?= $id ?>&image_id=<?= $img['id'] ?>" 
                               class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 opacity-0 group-hover:opacity-100 transition"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette image ?');"
                               title="Supprimer cette image">
                                ×
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Input pour ajouter de nouvelles images -->
            <div>
                <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                    Ajouter des images supplémentaires
                </label>
                <input type="file" name="additional_images[]" accept="image/*" multiple
                       class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                <p class="font-inter text-xs text-gray-500 mt-1">
                    Vous pouvez sélectionner plusieurs images à la fois. Formats acceptés : JPG, PNG, GIF, WEBP
                </p>
            </div>
        </div>
        
        <!-- 
          Note : Le champ "Mode d'utilisation" a été retiré car la colonne 'usage' 
          n'existe pas dans la table products. Les informations d'utilisation 
          peuvent être ajoutées dans la description du produit.
        -->
        
        <!-- Boutons -->
        <div class="flex gap-4">
            <button type="submit" 
                    class="font-inter px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
                Enregistrer les modifications
            </button>
            <a href="products.php" 
               class="font-inter px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Annuler
            </a>
        </div>
        
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>

