<?php
// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description'] ?? '');
    
    $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    if ($stmt->execute([$name, $description])) {
        $_SESSION['success_message'] = "Catégorie ajoutée avec succès !";
        header("Location: categories.php");
        exit;
    }
}
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Ajouter une catégorie</h1>

<form method="POST" class="bg-white rounded-lg shadow-md p-6 space-y-6">
    <div>
        <label class="font-inter block text-sm font-medium text-gray-700 mb-2">Nom *</label>
        <input type="text" name="name" required
               class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500">
    </div>
    <div>
        <label class="font-inter block text-sm font-medium text-gray-700 mb-2">Description</label>
        <textarea name="description" rows="4"
                  class="font-inter w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500"></textarea>
    </div>
    <div class="flex gap-4">
        <button type="submit" 
                class="font-inter px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
            Ajouter
        </button>
        <a href="categories.php" 
           class="font-inter px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
            Annuler
        </a>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>

