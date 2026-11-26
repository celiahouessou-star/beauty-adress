<?php
// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT o.*, u.name as user_name, u.email as user_email 
                       FROM orders o 
                       LEFT JOIN users u ON o.user_id = u.id 
                       WHERE o.id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: orders.php");
    exit;
}

$stmt = $pdo->prepare("SELECT oi.*, p.name as product_name, p.image 
                       FROM order_items oi 
                       JOIN products p ON oi.product_id = p.id 
                       WHERE oi.order_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Commande #<?= $order['id'] ?></h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="font-moragon text-xl font-bold mb-4">Informations client</h2>
        <p class="font-inter"><strong>Nom :</strong> <?= htmlspecialchars($order['user_name'] ?? 'N/A') ?></p>
        <p class="font-inter"><strong>Email :</strong> <?= htmlspecialchars($order['user_email'] ?? 'N/A') ?></p>
        <p class="font-inter"><strong>Statut :</strong> 
            <span class="font-inter px-2 py-1 text-xs font-semibold rounded-full 
                <?= 
                    $order['status'] == 'annulée' ? 'bg-red-100 text-red-800' :
                    (in_array($order['status'], ['payée', 'expédiée', 'livrée']) ? 'bg-green-100 text-green-800' : 
                    ($order['status'] == 'en attente' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) 
                ?>">
                <?= htmlspecialchars($order['status']) ?>
            </span>
        </p>
        
        <!-- Formulaire pour changer le statut -->
        <div class="mt-4">
            <label class="font-inter block text-sm font-medium text-gray-700 mb-2">
                Modifier le statut :
            </label>
            <form method="POST" action="order_update_status.php" class="flex items-center gap-2">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <select name="status" 
                        class="font-inter border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                    <option value="en attente" <?= $order['status'] == 'en attente' ? 'selected' : '' ?>>En attente</option>
                    <option value="payée" <?= $order['status'] == 'payée' ? 'selected' : '' ?>>Payée</option>
                    <option value="expédiée" <?= $order['status'] == 'expédiée' ? 'selected' : '' ?>>Expédiée</option>
                    <option value="livrée" <?= $order['status'] == 'livrée' ? 'selected' : '' ?>>Livrée</option>
                    <option value="annulée" <?= $order['status'] == 'annulée' ? 'selected' : '' ?>>Annulée</option>
                </select>
                <button type="submit" 
                        class="font-inter px-4 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
                    Mettre à jour
                </button>
            </form>
        </div>
        <p class="font-inter"><strong>Date :</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="font-moragon text-xl font-bold mb-4">Résumé</h2>
        <p class="font-inter text-2xl font-bold text-pink-600">
            Total : <?= number_format((float)$order['total_price'], 2, ',', ' ') ?> €
        </p>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md p-6 mt-6">
    <h2 class="font-moragon text-xl font-bold mb-4">Produits commandés</h2>
    <div class="space-y-4">
        <?php foreach ($items as $item): ?>
            <div class="flex items-center gap-4 border-b pb-4">
                <!-- 
                  Image du produit avec le même style que l'interface client
                  Chemin relatif depuis admin/ vers assets/img/
                -->
                <img src="../assets/img/<?= htmlspecialchars($item['image']) ?>" 
                     alt="<?= htmlspecialchars($item['product_name']) ?>"
                     class="w-20 h-20 object-cover rounded-md"
                     onerror="this.src='../assets/img/default.jpg'; this.onerror=null;">
                <div class="flex-1">
                    <p class="font-inter font-semibold"><?= htmlspecialchars($item['product_name']) ?></p>
                    <p class="font-inter text-sm text-gray-500">
                        Quantité : <?= $item['quantity'] ?> × <?= number_format((float)$item['price'], 2, ',', ' ') ?> €
                    </p>
                </div>
                <p class="font-inter font-semibold">
                    <?= number_format((float)$item['quantity'] * $item['price'], 2, ',', ' ') ?> €
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<a href="orders.php" 
   class="font-inter inline-block mt-6 px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
    Retour à la liste
</a>

<?php require_once 'includes/footer.php'; ?>

