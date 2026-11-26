<?php
/**
 * Fichier search_ajax.php
 * Gère la recherche dynamique (autocomplétion) des produits
 * Retourne les résultats au format JSON pour l'affichage en temps réel
 */

// Démarrage de la session si nécessaire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion de la connexion à la base de données
include 'includes/db.php';

// Récupération du terme de recherche depuis la requête AJAX
// Nettoyage et sécurisation de l'entrée utilisateur
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Tableau pour stocker les résultats
$results = [];

// Si le terme de recherche n'est pas vide (au moins 2 caractères pour éviter trop de résultats)
if (strlen($query) >= 2) {
    // Requête SQL pour rechercher dans le nom et la description des produits
    // LIKE avec % permet de rechercher des correspondances partielles
    $sql = "SELECT id, name, price, image 
            FROM products 
            WHERE name LIKE ? OR description LIKE ?
            ORDER BY name ASC
            LIMIT 10";
    
    // Préparation de la requête pour éviter les injections SQL
    $stmt = $pdo->prepare($sql);
    
    // Exécution avec les paramètres de recherche (recherche insensible à la casse)
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm]);
    
    // Récupération de tous les résultats
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// En-tête HTTP pour indiquer que la réponse est au format JSON
header('Content-Type: application/json');

// Encodage des résultats en JSON et affichage
// JSON_UNESCAPED_UNICODE permet d'afficher correctement les caractères accentués
echo json_encode($results, JSON_UNESCAPED_UNICODE);
?>

