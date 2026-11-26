<?php
/**
 * Fichier admin/services.php
 * Gestion des prestations/services
 * Note: Les services sont actuellement codés en dur dans prendre_rdv.php
 * Cette page permet de les visualiser et de les gérer
 */

// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

// Récupération des services depuis la base de données
try {
    $stmt = $pdo->query("SELECT * FROM services ORDER BY name ASC");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si la table n'existe pas encore, on affiche un message
    $services = [];
    $_SESSION['error_message'] = "La table 'services' n'existe pas encore. Veuillez l'exécuter dans la base de données.";
}
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="font-moragon text-3xl font-bold text-pink-600">Gestion des Prestations</h1>
    <a href="service_add.php" 
       class="font-inter px-6 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition">
        + Ajouter une prestation
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix</th>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durée</th>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($services as $service): ?>
                    <tr>
                        <td class="font-inter px-6 py-4 text-sm font-medium text-gray-900">
                            <?= htmlspecialchars($service['name']) ?>
                        </td>
                        <td class="font-inter px-6 py-4 text-sm text-gray-900">
                            <?= number_format($service['price'], 2, ',', ' ') ?> €
                        </td>
                        <td class="font-inter px-6 py-4 text-sm text-gray-500">
                            <?= floor($service['duration'] / 60) ?>h<?= $service['duration'] % 60 > 0 ? sprintf('%02d', $service['duration'] % 60) : '00' ?>
                        </td>
                        <td class="font-inter px-6 py-4 text-sm text-gray-500">
                            <?= htmlspecialchars($service['description']) ?>
                        </td>
                        <td class="font-inter px-6 py-4 text-sm">
                            <a href="service_edit.php?id=<?= $service['id'] ?>" 
                               class="font-inter text-blue-600 hover:text-blue-800 mr-4">Modifier</a>
                            <a href="service_delete.php?id=<?= $service['id'] ?>" 
                               class="font-inter text-red-600 hover:text-red-800"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette prestation ?');">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($services)): ?>
    <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <p class="font-inter text-sm text-yellow-800">
            <strong>Note :</strong> Aucune prestation trouvée. 
            <a href="service_add.php" class="text-pink-600 hover:underline">Ajoutez votre première prestation</a>.
        </p>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

