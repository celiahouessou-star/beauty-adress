<?php
/**
 * Fichier send_contact.php
 * Traitement du formulaire de contact
 * Enregistre le message en base de données et envoie un email
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion de la connexion à la base de données
include "includes/db.php";

// ============================================
// VÉRIFICATION DES CHAMPS OBLIGATOIRES
// ============================================
// Vérification que tous les champs sont remplis
if (
    empty($_POST['name']) ||
    empty($_POST['email']) ||
    empty($_POST['subject']) ||
    empty($_POST['message'])
) {
    header("Location: contact.php?success=0");
    exit;
}

// ============================================
// SÉCURISATION ET VALIDATION DES DONNÉES
// ============================================
// Nettoyage et sécurisation des données saisies
$name = htmlspecialchars(trim($_POST['name']));
$email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$subject = htmlspecialchars(trim($_POST['subject']));
$message = htmlspecialchars(trim($_POST['message']));

// Vérification que l'email est valide
if (!$email) {
    header("Location: contact.php?success=0");
    exit;
}

// ============================================
// ENREGISTREMENT EN BASE DE DONNÉES
// ============================================
try {
    // Insertion du message dans la table 'messages'
    // Le champ 'is_read' est par défaut à 0 (non lu)
    // Le champ 'created_at' est automatiquement rempli par MySQL
    $stmt = $pdo->prepare("
        INSERT INTO messages (name, email, subject, message) 
        VALUES (?, ?, ?, ?)
    ");
    
    $stmt->execute([$name, $email, $subject, $message]);
    
    // Message enregistré avec succès
    $messageSaved = true;
    
} catch (PDOException $e) {
    // En cas d'erreur, on log l'erreur mais on continue quand même
    // pour permettre l'envoi de l'email si possible
    error_log("Erreur lors de l'enregistrement du message : " . $e->getMessage());
    $messageSaved = false;
}

// ============================================
// ENVOI DE L'EMAIL (OPTIONNEL)
// ============================================
// Adresse email qui recevra le message
// ⚠️ REMPLACEZ PAR VOTRE ADRESSE EMAIL
$to = "tonemail@example.com";

// Construction du message complet pour l'email
$fullMessage = "Nom : $name\n";
$fullMessage .= "Email : $email\n\n";
$fullMessage .= "Sujet : $subject\n\n";
$fullMessage .= "Message :\n$message\n";

// En-têtes de l'email
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Tentative d'envoi de l'email
// Note : L'envoi d'email peut échouer selon la configuration du serveur
// mais cela n'empêche pas l'enregistrement en base de données
@mail($to, $subject, $fullMessage, $headers);

// ============================================
// REDIRECTION
// ============================================
// Redirection vers la page de contact avec un message de succès
// Le message est enregistré en base de données, même si l'email n'a pas pu être envoyé
header("Location: contact.php?success=1");
exit;
?>