<?php
/**
 * Fichier save_rdv.php
 * Traitement du formulaire de réservation de rendez-vous
 * IMPORTANT : Nécessite que l'utilisateur soit connecté
 */

// Démarrage de la session PHP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// VÉRIFICATION DE LA CONNEXION UTILISATEUR
// ============================================
// Vérification si l'utilisateur est connecté
// $_SESSION['user_id'] est défini lors de la connexion (voir login.php)
if (!isset($_SESSION['user_id'])) {
    // Si l'utilisateur n'est pas connecté, redirection vers la page de connexion
    // avec un message indiquant qu'il faut créer un compte
    $_SESSION['redirect_after_login'] = "prendre_rdv.php";
    $_SESSION['login_message'] = "Veuillez vous connecter ou créer un compte pour réserver un rendez-vous.";
    header("Location: login.php");
    exit;
}

// Inclusion de la connexion à la base de données
include "includes/db.php";

// ============================================
// VÉRIFICATION DES CHAMPS OBLIGATOIRES
// ============================================
// Vérification des champs obligatoires
if (
    !isset($_POST['service']) || $_POST['service'] === "" ||
    !isset($_POST['name'])    || $_POST['name'] === "" ||
    !isset($_POST['email'])   || $_POST['email'] === "" ||
    !isset($_POST['phone'])   || $_POST['phone'] === "" ||
    !isset($_POST['date'])    || $_POST['date'] === "" ||
    !isset($_POST['time'])    || $_POST['time'] === ""
) {
    header("Location: form_rdv.php?error=1");
    exit;
}

// Sécurisation
$service = htmlspecialchars($_POST['service']);
$name    = htmlspecialchars($_POST['name']);
$email   = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$phone   = htmlspecialchars($_POST['phone']);
$date    = $_POST['date'];
$time    = $_POST['time'];

// Vérif email
if (!$email) {
    header("Location: form_rdv.php?error=1");
    exit;
}

// Requête d'insertion
$sql = $pdo->prepare("
    INSERT INTO appointments (service, client_name, email, phone, appointment_date, appointment_time)
    VALUES (?, ?, ?, ?, ?, ?)
");

$success = $sql->execute([$service, $name, $email, $phone, $date, $time]);

// Succès
if ($success) {
    header("Location: form_rdv.php?success=1&service=$service");
    exit;
} else {
    header("Location: form_rdv.php?error=1");
    exit;
}
?>
