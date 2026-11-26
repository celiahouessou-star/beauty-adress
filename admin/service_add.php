<?php
/**
 * Fichier admin/service_add.php
 * Ajout d'une prestation
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion des fichiers nécessaires SANS le header HTML
require_once __DIR__ . '/../includes/check_admin.php';
require_once __DIR__ . '/../includes/db.php';

// ============================================
// TRAITEMENT DU FORMULAIRE
// ============================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price']);
    $duration = intval($_POST['duration']); // Durée en minutes
    
    // Génération du slug à partir du nom (pour les URLs)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $name)));
    
    // Validation
    if (empty($name) || $price <= 0 || $duration <= 0) {
        $_SESSION['error_message'] = "Veuillez remplir tous les champs obligatoires avec des valeurs valides.";
    } else {
        try {
            // Vérification si un service avec le même slug existe déjà
            $stmtCheck = $pdo->prepare("SELECT id FROM services WHERE slug = ?");
            $stmtCheck->execute([$slug]);
            if ($stmtCheck->fetch()) {
                // Si le slug existe, on ajoute un timestamp pour le rendre unique
                $slug = $slug . '_' . time();
            }
            
            // Insertion du service
            $stmt = $pdo->prepare("INSERT INTO services (name, slug, description, price, duration) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$name, $slug, $description, $price, $duration])) {
                $_SESSION['success_message'] = "Prestation ajoutée avec succès !";
                header("Location: services.php");
                exit;
            } else {
                $_SESSION['error_message'] = "Erreur lors de l'ajout de la prestation.";
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = "Erreur : " . $e->getMessage();
        }
    }
}

// Inclusion du header admin MAINTENANT (après toutes les redirections possibles)
require_once 'includes/header.php';
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Ajouter une prestation</h1>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 font-inter">
        <?= htmlspecialchars($_SESSION['error_message']) ?>
    </div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<form method="POST" class="bg-white rounded-lg shadow-md p-6">
    <div class="space-y-6">
        
        <!-- Nom de la prestation -->
        <div>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Nom de la prestation *
            </label>
            <input type="text" name="name" required
                   class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        </div>
        
        <!-- Description -->
        <div>
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Description
            </label>
            <textarea name="description" rows="4"
                      class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        
        <!-- Prix et Durée -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                    Prix (€) *
                </label>
                <input type="number" name="price" step="0.01" min="0" required
                       class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                       value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
            </div>
            <div>
                <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                    Durée (minutes) *
                </label>
                <input type="number" name="duration" min="1" required
                       class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                       value="<?= htmlspecialchars($_POST['duration'] ?? '') ?>"
                       placeholder="Ex: 90 pour 1h30">
                <p class="font-inter text-xs text-gray-500 mt-1">Exemple : 90 = 1h30, 105 = 1h45</p>
            </div>
        </div>
        
        <!-- Boutons -->
        <div class="flex gap-4">
            <button type="submit" 
                    class="font-inter px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
                Ajouter la prestation
            </button>
            <a href="services.php" 
               class="font-inter px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                Annuler
            </a>
        </div>
        
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>
