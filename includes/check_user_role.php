<?php
/**
 * Fichier includes/check_user_role.php
 * Vérifie périodiquement le rôle de l'utilisateur dans la base de données
 * et met à jour la session si le rôle a changé
 */

// Vérification si l'utilisateur est connecté
if (isset($_SESSION['user_id'])) {
    // Inclusion de la connexion à la base de données
    require_once __DIR__ . '/db.php';
    
    // Récupération du rôle actuel dans la base de données
    $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $currentRoleInDb = $user['role'];
        $currentRoleInSession = $_SESSION['user_role'] ?? null;
        
        // Si le rôle a changé dans la base de données
        if ($currentRoleInDb !== $currentRoleInSession) {
            // Mise à jour du rôle dans la session
            $_SESSION['user_role'] = $currentRoleInDb;
            
            // Si l'utilisateur était admin et n'est plus admin
            if ($currentRoleInSession === 'admin' && $currentRoleInDb === 'user') {
                // Si on est dans l'interface admin, redirection vers la page d'accueil
                if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) {
                    $_SESSION['role_changed_message'] = "Votre rôle a été modifié. Vous n'êtes plus administrateur.";
                    header("Location: ../index.php");
                    exit;
                }
                // Si on est en mode visualisation admin, on retire le paramètre admin
                if (isset($_GET['admin']) && $_GET['admin'] == '1') {
                    // Redirection vers la même page sans le paramètre admin
                    $currentUrl = strtok($_SERVER["REQUEST_URI"], '?');
                    header("Location: " . $currentUrl);
                    exit;
                }
            }
            
            // Si l'utilisateur était user et est maintenant admin
            if ($currentRoleInSession === 'user' && $currentRoleInDb === 'admin') {
                // Pas de redirection automatique, l'utilisateur peut continuer à naviguer
                // Il pourra accéder à l'interface admin lors de sa prochaine navigation
            }
        }
    }
}
?>

