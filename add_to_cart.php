<?php
/**
 * Fichier add_to_cart.php
 * Gère l'ajout de produits au panier
 * Redirige vers la page d'origine (produits.php) au lieu de la page panier
 */

// Démarrage de la session PHP
session_start();
// Inclusion de la connexion à la base de données
include 'includes/db.php';

// Vérification que l'ID du produit est présent dans l'URL
if (!isset($_GET['id'])) {
    // Si pas d'ID, redirection vers la page produits
    header("Location: produits.php");
    exit;
}

// Récupération et sécurisation de l'ID du produit (conversion en entier)
$id = intval($_GET['id']);

// Récupération de la quantité depuis l'URL (par défaut 1 si non spécifiée)
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
// Sécurité : la quantité doit être au moins 1
if ($quantity < 1) {
    $quantity = 1;
}

// Vérification que le produit existe dans la base de données
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Si le produit n'existe pas, redirection vers la page produits
if (!$product) {
    header("Location: produits.php");
    exit;
}

// Initialisation du panier dans la session s'il n'existe pas
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ajout du produit au panier
// Si le produit existe déjà dans le panier → augmentation de la quantité
if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] += $quantity;
    $message = $quantity . " " . ($quantity > 1 ? "articles ajoutés" : "article ajouté") . " pour " . htmlspecialchars($product['name']);
} else {
    // Si le produit n'existe pas dans le panier → ajout avec la quantité spécifiée
    $_SESSION['cart'][$id] = [
        'id' => $id,
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'quantity' => $quantity
    ];
    $message = $quantity . " " . ($quantity > 1 ? "articles" : "article") . " de " . htmlspecialchars($product['name']) . " ajouté" . ($quantity > 1 ? "s" : "") . " au panier !";
}

// Stockage du message de confirmation dans la session pour l'afficher sur la page produits
$_SESSION['cart_message'] = $message;

// Récupération de la page d'origine depuis le paramètre 'return' ou HTTP_REFERER
// Cela permet de revenir à la page d'où on vient (produits.php, produit.php, index.php, etc.)
$returnPage = 'produits.php'; // Par défaut

// Si un paramètre 'return' est fourni, on l'utilise
if (isset($_GET['return']) && !empty($_GET['return'])) {
    $returnPage = $_GET['return'];
} 
// Sinon, on essaie de récupérer la page d'origine depuis HTTP_REFERER
elseif (isset($_SERVER['HTTP_REFERER'])) {
    $referer = parse_url($_SERVER['HTTP_REFERER']);
    $refererPath = isset($referer['path']) ? basename($referer['path']) : '';
    
    // Si on vient de produit.php, on y retourne avec l'ID
    if (strpos($refererPath, 'produit.php') !== false && isset($referer['query'])) {
        parse_str($referer['query'], $queryParams);
        if (isset($queryParams['id'])) {
            $returnPage = 'produit.php?id=' . intval($queryParams['id']);
        }
    } elseif ($refererPath == 'produit.php' || $refererPath == 'index.php' || $refererPath == 'produits.php') {
        $returnPage = $refererPath . (isset($referer['query']) ? '?' . $referer['query'] : '');
    }
}

// Redirection vers la page d'origine au lieu de la page panier
header("Location: " . $returnPage);
exit;
?>
