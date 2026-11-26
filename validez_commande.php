<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$favoritesCount = isset($_SESSION['favorites'])
    ? count($_SESSION['favorites'])
    : 0;

// Inclusion de la connexion à la base de données
include 'includes/db.php';

// Sécurité : panier vide ⇒ retour
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

// Vérification si l'utilisateur est connecté
// La table orders nécessite un user_id NOT NULL
// Si l'utilisateur n'est pas connecté, on le redirige vers la connexion
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = "commande.php";
    $_SESSION['login_message'] = "Veuillez vous connecter ou créer un compte pour finaliser votre commande.";
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Vérification des champs
if (
    empty($_POST['name']) ||
    empty($_POST['email']) ||
    empty($_POST['address'])
) {
    header("Location: commande.php");
    exit;
}

$name = htmlspecialchars($_POST['name']);
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$address = htmlspecialchars($_POST['address']);

if (!$email) {
    header("Location: commande.php");
    exit;
}

// Calcul total
$total = 0;
$cart = $_SESSION['cart'];

foreach ($cart as $item) {
    $total += (float)$item['price'] * (int)$item['quantity'];
}

// Message de commande
$message = "Nouvelle commande :\n\n";
$message .= "Nom : $name\n";
$message .= "Email : $email\n";
$message .= "Adresse : $address\n\n";
$message .= "Produits commandés :\n";

foreach ($cart as $item) {
    $message .= "- {$item['name']} × {$item['quantity']} = " .
                number_format($item['price'] * $item['quantity'], 2) . " €\n";
}

$message .= "\nTotal : " . number_format($total, 2) . " €\n\n";
$message .= "Merci d'utiliser Beauty Address 💗";

// -----------------------------------------------------------
// 📩 ENVOI EMAIL AVEC MAILTRAP
// -----------------------------------------------------------
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // Identifiants SMTP définis dans includes/config.php
    if (!defined('SMTP_HOST') || SMTP_HOST === '') {
        throw new Exception('SMTP non configuré');
    }
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->Port = SMTP_PORT;

    $mail->setFrom('no-reply@beautyaddress.com', 'Beauty Address');
    $mail->addAddress('test@beauty.local');

    $mail->Subject = 'Nouvelle commande Beauty Address';
    $mail->Body = $message;

    $mail->send();

} catch (Exception $e) {
    // L'erreur d'email ne bloque pas l'enregistrement de la commande
    // On continue même si l'email n'a pas pu être envoyé
    error_log("Erreur envoi email commande : " . $mail->ErrorInfo);
}

// ============================================
// ENREGISTREMENT DE LA COMMANDE EN BASE DE DONNÉES
// ============================================
try {
    // Début de la transaction pour garantir la cohérence des données
    // Si une erreur survient, toutes les opérations seront annulées
    $pdo->beginTransaction();
    
    // Insertion de la commande dans la table orders
    // Le statut est défini à 'payée' car la commande est validée et payée par le client
    $stmtOrder = $pdo->prepare("
        INSERT INTO orders (user_id, total_price, status) 
        VALUES (?, ?, 'payée')
    ");
    
    $stmtOrder->execute([$userId, $total]);
    $orderId = $pdo->lastInsertId();
    
    // Insertion de chaque produit dans la table order_items
    foreach ($cart as $item) {
        $productId = (int)$item['id'];
        $quantity = (int)$item['quantity'];
        $price = (float)$item['price'];
        
        $stmtItem = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, quantity, price) 
            VALUES (?, ?, ?, ?)
        ");
        
        $stmtItem->execute([$orderId, $productId, $quantity, $price]);
    }
    
    // Validation de la transaction
    $pdo->commit();
    
    // ✔️ Vider le panier APRÈS l'enregistrement réussi
    unset($_SESSION['cart']);
    
    // ✔️ Message de succès
    $_SESSION['order_success'] = "Merci pour votre commande #" . $orderId . " 💗! Elle est en cours de préparation.
Nous vous contacterons rapidement pour confirmer l'expédition 💗";
    
} catch (PDOException $e) {
    // En cas d'erreur, annulation de la transaction
    $pdo->rollBack();
    
    // Message d'erreur
    $_SESSION['order_error'] = "Une erreur est survenue lors de l'enregistrement de votre commande. Veuillez réessayer.";
    error_log("Erreur enregistrement commande : " . $e->getMessage());
    
    // Redirection vers la page de commande avec erreur
    header("Location: commande.php");
    exit;
}

// ✔️ Redirection
header("Location: cart.php");
exit;
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Validez la Commande</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">


  <style>
    body {
      font-family: 'Moragon', sans-serif;
    }

    @font-face {
  font-family: 'Moragon';
  src: url('fonts/Moragon-light-Italic.ttf') format('truetype');
  font-weight: light;
  font-style: italic;
}

.font-moragon {
  font-family: 'Moragon', serif;
}

.font-inter {
    font-family: 'Inter', sans-serif;
  }

  </style>
</head>
<body>

  <!-- Header -->
   
  <header class="bg-white shadow">
  <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 py-4 flex items-center gap-4 sm:gap-8">

    <!-- LOGO -->
    <a href="index.php" class="shrink-0">
      <img src="assets/logo.png" alt="Logo" class="w-14 h-14 object-contain">
    </a>

   

    <!-- LIENS (zone qui peut rétrécir) -->
    <!-- 
      Navigation principale avec la police Moragon (même police que les titres)
      La classe font-moragon applique la police Moragon pour la cohérence visuelle
    -->
    <nav class="font-moragon flex-1 min-w-0 flex items-center justify-center gap-4 sm:gap-6 md:gap-8
                text-xs sm:text-sm whitespace-nowrap tracking-wider">
      <a href="index.php" class="hover:text-pink-500">ACCUEIL</a>
      <a href="produits.php" class="hover:text-pink-500">PRODUITS</a>
      <a href="prendre_rdv.php" class="hover:text-pink-500">RÉSERVER</a>
      <a href="contact.php" class="hover:text-pink-500">CONTACT</a>
    </nav>


     <!-- RECHERCHE DYNAMIQUE -->
    <!-- 
      Formulaire de recherche avec autocomplétion en temps réel
      Affiche les résultats pendant que l'utilisateur tape
      Barre de recherche agrandie et améliorée visuellement
    -->
    <form action="search.php" method="GET" class="relative shrink-0">
     <div class="relative">
       <!-- 
         Input de recherche agrandi et stylisé
         Largeur responsive : plus large sur grands écrans
         Padding augmenté pour un meilleur confort de saisie
         Bordures et ombres pour un effet moderne
       -->
       <input 
         type="text" 
         name="q" 
         id="searchInput"
         placeholder="Rechercher un produit..."
         autocomplete="off"
         class="w-40 sm:w-56 md:w-72 lg:w-80 px-4 py-2.5 pr-10 rounded-full 
                border-2 border-gray-300 bg-white
                focus:outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-200
                text-sm font-inter
                shadow-sm hover:shadow-md transition-all duration-200
                placeholder:text-gray-400">

       <!-- 
         Bouton de recherche amélioré
         Positionné à droite avec un meilleur style
         Icône plus visible et interactive
       -->
       <button 
         type="submit" 
         class="absolute right-2 top-1/2 -translate-y-1/2 
                text-gray-500 hover:text-pink-500 
                transition-colors duration-200
                focus:outline-none"
         title="Rechercher">
         <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
           <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
         </svg>
       </button>
       
       <!-- Conteneur pour afficher les résultats de recherche dynamique -->
       <!-- 
         Résultats affichés en dessous de la barre de recherche
         Visible uniquement quand il y a des résultats
         Style amélioré avec ombre et bordures arrondies
       -->
       <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 
                                      bg-white border-2 border-gray-200 rounded-xl 
                                      shadow-xl z-50 max-h-96 overflow-y-auto hidden
                                      w-full">
         <!-- Les résultats seront injectés ici par JavaScript -->
       </div>
     </div>
    </form>

    <!-- Script JavaScript pour la recherche dynamique -->
    <script>
      /**
       * Fonction pour gérer la recherche dynamique (autocomplétion)
       * Affiche les résultats en temps réel pendant que l'utilisateur tape
       */
      (function() {
        // Récupération des éléments DOM
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        
        // Si les éléments n'existent pas, arrêter l'exécution
        if (!searchInput || !searchResults) {
          return;
        }
        
        // Variable pour stocker le délai de la requête (debounce)
        let searchTimeout;
        
        // Écoute de l'événement de saisie dans le champ de recherche
        searchInput.addEventListener('input', function() {
          // Récupération de la valeur saisie
          const query = this.value.trim();
          
          // Annulation du délai précédent si l'utilisateur continue à taper
          clearTimeout(searchTimeout);
          
          // Si le champ est vide, masquer les résultats
          if (query.length < 2) {
            searchResults.classList.add('hidden');
            searchResults.innerHTML = '';
            return;
          }
          
          // Délai de 300ms avant d'envoyer la requête (debounce)
          // Cela évite de faire trop de requêtes pendant que l'utilisateur tape
          searchTimeout = setTimeout(function() {
            // Envoi de la requête AJAX vers search_ajax.php
            fetch('search_ajax.php?q=' + encodeURIComponent(query))
              .then(function(response) {
                // Conversion de la réponse en JSON
                return response.json();
              })
              .then(function(products) {
                // Affichage des résultats
                displayResults(products);
              })
              .catch(function(error) {
                // Gestion des erreurs (affichage dans la console)
                console.error('Erreur de recherche:', error);
                searchResults.classList.add('hidden');
              });
          }, 300);
        });
        
        /**
         * Fonction pour afficher les résultats de recherche
         * @param {Array} products - Tableau des produits trouvés
         */
        function displayResults(products) {
          // Si aucun produit trouvé, afficher un message stylisé
          if (products.length === 0) {
            searchResults.innerHTML = '<div class="p-6 text-gray-500 text-sm text-center font-inter">Aucun produit trouvé</div>';
            searchResults.classList.remove('hidden');
            return;
          }
          
          // Construction du HTML pour afficher les produits
          let html = '';
          
          // Parcours de chaque produit trouvé
          products.forEach(function(product) {
            // Formatage du prix avec 2 décimales
            const price = parseFloat(product.price).toFixed(2).replace('.', ',');
            
            // Création d'un élément cliquable pour chaque produit
            // Style amélioré avec meilleur espacement et effets visuels
            html += `
              <a href="produit.php?id=${product.id}" 
                 class="flex items-center gap-4 p-4 hover:bg-pink-50 transition-all duration-200 
                        cursor-pointer border-b border-gray-100 last:border-b-0
                        hover:shadow-sm">
                <!-- Image du produit (si disponible) -->
                ${product.image ? `
                  <img src="assets/img/${product.image}" 
                       alt="${product.name}" 
                       class="w-16 h-16 object-cover rounded-lg shadow-sm">
                ` : `
                  <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center shadow-sm">
                    <span class="text-gray-400 text-2xl">📦</span>
                  </div>
                `}
                
                <!-- Informations du produit -->
                <div class="flex-1 min-w-0">
                  <div class="font-inter font-semibold text-base text-gray-900 truncate mb-1">
                    ${product.name}
                  </div>
                  <div class="font-inter text-sm text-pink-500 font-bold">
                    ${price} €
                  </div>
                </div>
                
                <!-- Icône flèche pour indiquer que c'est cliquable -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
              </a>
            `;
          });
          
          // Injection du HTML dans le conteneur de résultats
          searchResults.innerHTML = html;
          
          // Affichage du conteneur de résultats
          searchResults.classList.remove('hidden');
        }
        
        // Masquer les résultats quand on clique en dehors
        document.addEventListener('click', function(event) {
          // Si le clic n'est pas dans la zone de recherche
          if (!searchInput.contains(event.target) && !searchResults.contains(event.target)) {
            searchResults.classList.add('hidden');
          }
        });
        
        // Masquer les résultats quand on appuie sur Échap
        searchInput.addEventListener('keydown', function(event) {
          if (event.key === 'Escape') {
            searchResults.classList.add('hidden');
          }
        });
      })();
    </script>

    <!-- ACTIONS -->
    <div class="shrink-0 flex items-center gap-3 sm:gap-4">
      
      <!-- Favoris -->
      <a href="favoris.php" class="p-3 border rounded-lg hover:bg-pink-100" title="Favoris">❤</a>
      
       <!-- Panier -->
      <a href="cart.php" class="p-3 bg-black text-white rounded-lg" title="Panier">🛒</a>
      
       <!-- Compte -->
      <a href="login.php" class="p-3 border rounded-lg hover:bg-pink-100" title="Compte">👤</a>
    </div>

  </div>
</header>


<body class="bg-gray-50">

<div class="max-w-xl mx-auto mt-20 bg-white shadow p-10 rounded-lg text-center">
    <a href="index.php"
       class="bg-pink-500 text-white px-6 py-3 rounded-lg font-inter hover:bg-pink-600">
        Retour à l'accueil
    </a>
</div>

</body>
</html>
