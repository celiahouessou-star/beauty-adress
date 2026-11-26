<?php
/**
 * Fichier admin/appointments.php
 * Liste des rendez-vous
 */

// Inclusion du header admin (qui inclut aussi la connexion à la base de données)
require_once 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM appointments 
                     ORDER BY appointment_date DESC, appointment_time DESC");
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1 class="font-moragon text-3xl font-bold text-pink-600 mb-6">Gestion des Rendez-vous</h1>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <?php if (empty($appointments)): ?>
        <div class="p-8 text-center">
            <p class="font-inter text-gray-500">Aucun rendez-vous pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Service</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Heure</th>
                        <th class="font-inter px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td class="font-inter px-6 py-4 text-sm text-gray-900">
                                <?= htmlspecialchars($appointment['service']) ?>
                            </td>
                            <td class="font-inter px-6 py-4 text-sm text-gray-900">
                                <?= htmlspecialchars($appointment['client_name']) ?>
                            </td>
                            <td class="font-inter px-6 py-4 text-sm text-gray-500">
                                <?= date('d/m/Y', strtotime($appointment['appointment_date'])) ?>
                            </td>
                            <td class="font-inter px-6 py-4 text-sm text-gray-500">
                                <?= date('H:i', strtotime($appointment['appointment_time'])) ?>
                            </td>
                            <td class="font-inter px-6 py-4 text-sm text-gray-500">
                                <p><?= htmlspecialchars($appointment['email']) ?></p>
                                <p><?= htmlspecialchars($appointment['phone']) ?></p>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

