<?php

// Démarrage de la session PHP si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// COMPTAGE DES FAVORIS
// ============================================
// Compte le nombre de produits dans les favoris
$favoritesCount = isset($_SESSION['favorites'])
    ? count($_SESSION['favorites'])
    : 0;

// ============================================
// COMPTAGE DES ARTICLES DANS LE PANIER
// ============================================
// Initialisation du compteur à 0
$cartCount = 0;

// Si le panier existe dans la session
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    // Parcours de tous les produits dans le panier
    foreach ($_SESSION['cart'] as $item) {
        // Addition de la quantité de chaque produit au compteur total
        // Cela permet d'afficher le nombre total d'articles (ex: 2x produit A + 3x produit B = 5 articles)
        if (isset($item['quantity'])) {
            $cartCount += (int)$item['quantity'];
        }
    }
}
    
// db
include "includes/db.php";

// Inclusion du fichier pour gérer le paramètre admin
require_once 'includes/admin_param.php';

// ============================================
// VÉRIFICATION DE LA CONNEXION UTILISATEUR
// ============================================
// Vérification si l'utilisateur est connecté
// $_SESSION['user_id'] est défini lors de la connexion (voir login.php)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupération des informations de l'utilisateur depuis la session
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Utilisateur';
$userEmail = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';

// Message de bienvenue (si existe)
$welcomeMessage = "";
if (isset($_SESSION['welcome'])) {
    $welcomeMessage = $_SESSION['welcome'];
    unset($_SESSION['welcome']); // affiché une seule fois
}

// ============================================
// RÉCUPÉRATION DES RENDEZ-VOUS DU CLIENT
// ============================================
// Récupération des rendez-vous depuis la base de données
// Utilisation de l'email de la session pour trouver les rendez-vous
$stmt = $pdo->prepare("SELECT * FROM appointments WHERE email = ? ORDER BY appointment_date DESC, appointment_time DESC");
$stmt->execute([$userEmail]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================
// RÉCUPÉRATION DES COMMANDES DU CLIENT
// ============================================
// Récupération des commandes depuis la base de données
// Utilisation de l'ID utilisateur de la session pour trouver les commandes
$userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Pour chaque commande, récupération des produits commandés
foreach ($orders as &$order) {
    $stmtItems = $pdo->prepare("
        SELECT oi.*, p.name as product_name, p.image as product_image 
        FROM order_items oi 
        LEFT JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmtItems->execute([$order['id']]);
    $order['items'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
}
unset($order); // Libération de la référence

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - Beauty Address</title>
    <script src="https://cdn.tailwindcss.com"></script>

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

<body class="bg-gray-100">

  <!-- Bandeau de retour admin (affiché uniquement si admin=1 dans l'URL et utilisateur est admin) -->
  <?php if ($showAdminBanner): ?>
    <div class="bg-blue-600 text-white py-2 px-4 shadow-md">
      <div class="max-w-7xl mx-auto flex items-center justify-between">
        <span class="font-inter text-sm">
          Mode visualisation admin - Vous consultez le site en tant qu'administrateur
        </span>
        <a href="admin/index.php" 
           class="font-inter px-4 py-1.5 bg-white text-blue-600 rounded-lg hover:bg-blue-50 transition text-sm font-semibold">
          Retour à l'administration
        </a>
      </div>
    </div>
  <?php endif; ?>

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
    <!-- 
      Ordre des icônes : Favoris, Panier, Compte
      Toutes les icônes ont un fond blanc avec contour rose et overlay rose au survol
    -->
    <div class="shrink-0 flex items-center gap-3 sm:gap-4">
      
   <!-- Favoris (1er) -->
      <!-- 
        Fond blanc avec overlay rose au survol
        Si des favoris existent : texte rose et contour rose
        Sinon : texte noir avec overlay rose au survol
      -->
      <a href="favoris.php" class="relative p-3 border rounded-lg bg-white transition
            <?= $favoritesCount > 0
              ? 'text-pink-500 border-pink-300 hover:bg-pink-100'
              : 'text-black border-gray-300 hover:bg-pink-100' ?>" title="Favoris">❤

              <?php if ($favoritesCount > 0): ?>
                <span class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full">
              <?= $favoritesCount ?>
                </span>
              <?php endif; ?>

      </a>

      <!-- Panier avec compteur (2ème) -->
      <!-- 
        Lien vers la page panier avec icône panier
        Le compteur affiche le nombre total d'articles dans le panier
        (somme de toutes les quantités de produits)
        Fond blanc avec overlay rose au survol
      -->
      <a href="cart.php" class="relative p-3 border rounded-lg bg-white transition
            <?= $cartCount > 0
              ? 'text-pink-500 border-pink-300 hover:bg-pink-100'
              : 'text-black border-gray-300 hover:bg-pink-100' ?>" title="Panier">
          <!-- Icône panier -->
          🛒
          
          <!-- Badge compteur : affiché uniquement si le panier contient des articles -->
          <?php if ($cartCount > 0): ?>
              <span class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs font-bold w-5 h-5 flex items-center justify-center rounded-full">
                  <?= $cartCount ?>
              </span>
          <?php endif; ?>
      </a>
      
      <!-- Compte (3ème) -->
      <!-- 
        Affichage conditionnel :
        - Si l'utilisateur est connecté : affiche "Bonjour [prénom]" + icône compte (lien vers profile)
        - Si l'utilisateur n'est pas connecté : affiche uniquement l'icône compte (lien vers login)
      -->
      <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_name'])): ?>
        <!-- 
          Utilisateur connecté : extraction du prénom (premier mot du nom complet)
          et affichage du message de bienvenue
        -->
        <?php
          // Extraction du prénom (premier mot du nom complet)
          $fullName = $_SESSION['user_name'];
          $firstName = explode(' ', trim($fullName))[0];
        ?>
        <div class="flex items-center gap-2">
          <!-- Icône compte (lien vers le profil) -->
          <a href="profile.php" class="p-3 border border-pink-300 rounded-lg bg-white hover:bg-pink-100 transition" title="Mon compte">👤</a>
          <!-- Message de bienvenue avec le prénom (à droite de l'icône) -->
          <span class="font-inter text-sm text-gray-700 hidden sm:inline">
            Bonjour <?= htmlspecialchars($firstName) ?> !
          </span>
        </div>
      <?php else: ?>
        <!-- Utilisateur non connecté : affichage uniquement de l'icône compte (lien vers login) -->
        <a href="login.php" class="p-3 border border-pink-300 rounded-lg bg-white hover:bg-pink-100 transition" title="Compte">👤</a>
      <?php endif; ?>
    </div>

  </div>
</header>

<!-- Contenu principal -->
<div class="max-w-5xl mx-auto mt-10">

    <!-- Message de bienvenue -->
    <?php if ($welcomeMessage) : ?>
        <div class="bg-pink-200 text-pink-800 px-4 py-3 rounded-lg mb-6 font-medium shadow">
            <?= htmlspecialchars($welcomeMessage) ?>
        </div>
    <?php endif; ?>

    <!-- Carte Profil -->
    <div class="bg-white shadow-lg p-8 rounded-2xl mb-10">
        <div class="flex justify-between items-start mb-4">
            <h1 class="text-3xl font-bold text-pink-500">Mon profil</h1>
            
            <!-- Bouton de déconnexion -->
            <!-- 
              Bouton pour se déconnecter
              Redirige vers logout.php qui détruit la session
              Style rose pour correspondre au thème du site
            -->
            <a href="logout.php" 
               class="font-inter px-4 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition text-sm">
                Se déconnecter
            </a>
        </div>

        <p class="text-lg font-inter"><strong>Nom :</strong> <?= htmlspecialchars($userName) ?></p>
        <p class="text-lg font-inter"><strong>Email :</strong> <?= htmlspecialchars($userEmail) ?></p>

        <p class="mt-4 text-gray-600 font-inter text-sm">
            Vous pouvez modifier vos informations prochainement (fonctionnalité en cours).
        </p>
    </div>

    <!-- Section Rendez-vous -->
    <div class="bg-white shadow-lg p-8 rounded-2xl mb-10">
        <h2 class="text-2xl font-bold text-pink-500 mb-6">Mes rendez-vous</h2>

        <?php if (count($appointments) === 0): ?>
            <p class="text-gray-500 font-inter">Vous n'avez encore pris aucun rendez-vous.</p>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($appointments as $appointment) : ?>
                    <div class="font-inter border p-4 rounded-lg shadow-sm bg-pink-50">
                        <p><strong>Service :</strong> <?= htmlspecialchars($appointment['service']) ?></p>
                        <p><strong>Date :</strong> <?= htmlspecialchars($appointment['appointment_date']) ?></p>
                        <p><strong>Heure :</strong> <?= htmlspecialchars($appointment['appointment_time']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Section Commandes -->
    <div class="bg-white shadow-lg p-8 rounded-2xl">
        <h2 class="text-2xl font-bold text-pink-500 mb-6">Mes commandes</h2>

        <?php if (count($orders) === 0): ?>
            <p class="text-gray-500 font-inter">Vous n'avez encore passé aucune commande.</p>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($orders as $order) : 
                    // Formatage de la date de commande
                    $orderDate = date('d/m/Y à H:i', strtotime($order['created_at']));
                    
                    // Traduction du statut en français
                    $statusLabels = [
                        'en attente' => 'En attente',
                        'payée' => 'Payée',
                        'expédiée' => 'Expédiée',
                        'livrée' => 'Livrée'
                    ];
                    $statusLabel = isset($statusLabels[$order['status']]) ? $statusLabels[$order['status']] : $order['status'];
                    
                    // Couleur selon le statut
                    $statusColors = [
                        'en attente' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                        'payée' => 'bg-blue-100 text-blue-800 border-blue-300',
                        'expédiée' => 'bg-purple-100 text-purple-800 border-purple-300',
                        'livrée' => 'bg-green-100 text-green-800 border-green-300'
                    ];
                    $statusColor = isset($statusColors[$order['status']]) ? $statusColors[$order['status']] : 'bg-gray-100 text-gray-800 border-gray-300';
                ?>
                    <div class="border-2 border-gray-200 p-6 rounded-lg shadow-sm hover:shadow-md transition">
                        <!-- En-tête de la commande -->
                        <div class="flex justify-between items-start mb-4 pb-4 border-b border-gray-200">
                            <div>
                                <h3 class="font-inter text-xl font-bold text-gray-800 mb-2">
                                    Commande #<?= $order['id'] ?>
                                </h3>
                                <p class="font-inter text-sm text-gray-600">
                                    Passée le <?= $orderDate ?>
                                </p>
                            </div>
                            <div class="text-right">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-inter font-semibold border <?= $statusColor ?>">
                                    <?= htmlspecialchars($statusLabel) ?>
                                </span>
                                <p class="font-inter text-xl font-bold text-pink-600 mt-2">
                                    <?= number_format((float)$order['total_price'], 2, ',', ' ') ?> €
                                </p>
                            </div>
                        </div>

                        <!-- Liste des produits de la commande -->
                        <?php if (!empty($order['items'])): ?>
                            <div class="space-y-3">
                                <h4 class="font-inter font-semibold text-gray-700 mb-2">Produits commandés :</h4>
                                <?php foreach ($order['items'] as $item): ?>
                                    <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                                        <?php if (!empty($item['product_image'])): ?>
                                            <img src="assets/img/<?= htmlspecialchars($item['product_image']) ?>" 
                                                 alt="<?= htmlspecialchars($item['product_name']) ?>"
                                                 class="w-16 h-16 object-cover rounded-md"
                                                 onerror="this.src='assets/img/default.jpg';">
                                        <?php else: ?>
                                            <div class="w-16 h-16 bg-gray-200 rounded-md flex items-center justify-center">
                                                <span class="text-gray-400 text-2xl">📦</span>
                                            </div>
                                        <?php endif; ?>
                                        <div class="flex-1">
                                            <p class="font-inter font-semibold text-gray-800">
                                                <?= htmlspecialchars($item['product_name'] ?? 'Produit supprimé') ?>
                                            </p>
                                            <p class="font-inter text-sm text-gray-600">
                                                Quantité : <?= $item['quantity'] ?> × <?= number_format((float)$item['price'], 2, ',', ' ') ?> €
                                            </p>
                                        </div>
                                        <p class="font-inter font-semibold text-gray-800">
                                            <?= number_format((float)($item['quantity'] * $item['price']), 2, ',', ' ') ?> €
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php include "includes/footer.php"; ?>
</body>
</html>
