<?php
include "includes/db.php";

$query = $_GET['q'] ?? '';
?>

<h2 class="text-2xl font-inter mb-6">
Résultats pour : <strong><?= htmlspecialchars($query) ?></strong>
</h2>

<?php
$stmt = $pdo->prepare("
    SELECT * FROM products 
    WHERE name LIKE ? OR description LIKE ?
");
$stmt->execute(["%$query%", "%$query%"]);
$results = $stmt->fetchAll();

if (!$results) {
    echo "<p>Aucun produit trouvé.</p>";
}

foreach ($results as $product) {
    echo "<p>{$product['name']} - {$product['price']} €</p>";
}
?>