  <?php
/**
 * Fichier prendre_rdv.php
 * Page de réservation de rendez-vous
 */

// Démarrage de la session PHP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion du fichier pour gérer le paramètre admin
require_once 'includes/admin_param.php';

// Comptage des favoris pour l'affichage dans le header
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
        if (isset($item['quantity'])) {
            $cartCount += (int)$item['quantity'];
        }
    }
}
?>





<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Beauty Adress</title>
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

  <header class="bg-white shadow">
  <div class="w-full max-w-7xl mx-auto px-4 sm:px-8 py-4 flex items-center gap-4 sm:gap-8">

    <!-- LOGO -->
    <a href="index.php<?= $adminParam ?>" class="shrink-0">
      <img src="assets/logo.png" alt="Logo" class="w-14 h-14 object-contain">
    </a>

   

    <!-- LIENS (zone qui peut rétrécir) -->
    <!-- 
      Navigation principale avec la police Moragon (même police que les titres)
      La classe font-moragon applique la police Moragon pour la cohérence visuelle
    -->
    <nav class="font-moragon flex-1 min-w-0 flex items-center justify-center gap-4 sm:gap-6 md:gap-8
                text-xs sm:text-sm whitespace-nowrap tracking-wider">
      <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
      <a href="index.php<?= $adminParam ?>" 
         class="hover:text-pink-500 <?= ($currentPage == 'index.php') ? 'text-pink-500 font-semibold' : 'text-gray-700' ?>">
        ACCUEIL
      </a>
      <a href="produits.php<?= $adminParam ?>" 
         class="hover:text-pink-500 <?= ($currentPage == 'produits.php' || $currentPage == 'produit.php') ? 'text-pink-500 font-semibold' : 'text-gray-700' ?>">
        PRODUITS
      </a>
      <a href="prendre_rdv.php<?= $adminParam ?>" 
         class="hover:text-pink-500 <?= ($currentPage == 'prendre_rdv.php' || $currentPage == 'form_rdv.php') ? 'text-pink-500 font-semibold' : 'text-gray-700' ?>">
        RÉSERVER
      </a>
      <a href="contact.php<?= $adminParam ?>" 
         class="hover:text-pink-500 <?= ($currentPage == 'contact.php') ? 'text-pink-500 font-semibold' : 'text-gray-700' ?>">
        CONTACT
      </a>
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
      <a href="favoris.php<?= $adminParam ?>" class="relative p-3 border rounded-lg transition
            <?= $favoritesCount > 0
              ? 'text-pink-500 border-pink-300 bg-pink-50'
              : 'text-black hover:bg-gray-100' ?>" title="Favoris">❤

              <?php if ($favoritesCount > 0): ?>
                <span class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full">
              <?= $favoritesCount ?>
                </span>
              <?php endif; ?>

      </a>

      <!-- Panier avec compteur -->
      <!-- 
        Lien vers la page panier avec icône panier
        Le compteur affiche le nombre total d'articles dans le panier
      -->
      <a href="cart.php<?= $adminParam ?>" class="relative p-3 border rounded-lg bg-white transition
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
        - Si l'utilisateur est connecté : affiche icône compte + "Bonjour [prénom]" (lien vers profile)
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
          <a href="profile.php<?= $adminParam ?>" class="p-3 border border-pink-300 rounded-lg bg-white hover:bg-pink-100 transition" title="Mon compte">👤</a>
          <!-- Message de bienvenue avec le prénom (à droite de l'icône) -->
          <span class="font-inter text-sm text-gray-700 hidden sm:inline">
            Bonjour <?= htmlspecialchars($firstName) ?> !
          </span>
        </div>
      <?php else: ?>
        <!-- Utilisateur non connecté : affichage uniquement de l'icône compte (lien vers login) -->
        <a href="login.php<?= $adminParam ?>" class="p-3 border border-pink-300 rounded-lg bg-white hover:bg-pink-100 transition" title="Compte">👤</a>
      <?php endif; ?>
    </div>

  </div>
</header>

  <main class="container mx-auto p-6">

<!-- Hero / Bannière -->
<section class="relative w-full h-[400px]">
  <!-- Image de fond -->
  <img src="assets/banniere.jpg" alt="Bannière cosmétique" class="w-full h-[400px] object-cover">

  <!-- Filtre léger pour lisibilité -->
  <div class="absolute inset-0 bg-black bg-opacity-10"></div>

  <!-- Bloc texte centré sur l'image -->
<div class="absolute inset-0 flex items-center justify-center">
  <div class="text-black text-center max-w-xl px-4">

    <!-- Titre -->
    <h1 class="font-moragon italic text-3xl text-white md:text-4xl font-light mb-4">
      Révélez la gloire de vos cheveux
    </h1>

    <!-- Sous-titre avec police INTER -->
    <p class="font-inter text-lg text-white leading-relaxed mb-6"> 
      Découvrez notre collection de produits premium<br>
      formulés avec des ingrédients naturels pour<br>
      nourrir, réparer et embellir vos cheveux.
    </p>

    <!-- Bouton -->
   <a href="profile.php<?= $adminParam ?>"
   class="font-inter px-6 py-3 bg-pink-300 text-black rounded-lg hover:bg-pink-500 transition">
  Mes Reservations
</a> 
  </div>
</div>

</section>
</br>
<div class="wrapper max-w-4xl mx-auto px-6 py-12">

    <!-- SECTION SERVICES -->
    <section id="services" class="mb-16">
        <h1 class="font-moragon text-3xl font-bold mb-10 text-pink-500 text-center">
            Nos Soins Capillaires
        </h1>

        <div class="space-y-8">
            <?php
            // Récupération des services depuis la base de données
            include 'includes/db.php';
            try {
                $stmt = $pdo->query("SELECT * FROM services ORDER BY name ASC");
                $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (empty($services)) {
                    echo '<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">';
                    echo '<p class="font-inter text-yellow-800">Aucune prestation disponible pour le moment.</p>';
                    echo '</div>';
                } else {
                    foreach ($services as $service):
                        // Formatage de la durée (ex: 90 minutes = 1h30)
                        $hours = floor($service['duration'] / 60);
                        $minutes = $service['duration'] % 60;
                        $durationDisplay = $hours . 'h' . ($minutes > 0 ? sprintf('%02d', $minutes) : '00');
                        
                        // Utilisation du slug pour l'URL
                        $serviceSlug = $service['slug'] ?? strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '_', $service['name'])));
            ?>
                        <div class="bg-white shadow-md rounded-xl p-6 border border-gray-100">
                            <h2 class="service-title text-xl font-moragon text-black mb-2">
                                <?= htmlspecialchars($service['name']) ?>
                            </h2>

                            <?php if (!empty($service['description'])): ?>
                                <p class="service-desc font-inter text-gray-700 mb-4">
                                    <?= htmlspecialchars($service['description']) ?>
                                </p>
                            <?php endif; ?>

                            <div class="service-footer flex justify-between items-center text-gray-700">
                                <a href="form_rdv.php?service=<?= urlencode($serviceSlug) ?>" 
                                   class="font-inter px-6 py-3 bg-pink-300 text-black rounded-lg hover:bg-pink-500 transition">
                                    Réserver maintenant
                                </a>
                                <span><?= number_format($service['price'], 2, ',', ' ') ?> € • <?= $durationDisplay ?></span>
                            </div>
                        </div>
            <?php
                    endforeach;
                }
            } catch (PDOException $e) {
                // En cas d'erreur, afficher un message
                echo '<div class="bg-red-50 border border-red-200 rounded-lg p-4">';
                echo '<p class="font-inter text-red-800">Erreur lors du chargement des prestations.</p>';
                echo '</div>';
            }
            ?>

        </div>
    </section>


    <!-- SECTION INFORMATIONS -->
    <section class="card bg-white shadow-md rounded-xl p-8 border border-gray-100">
        <h1 class="font-moragon text-3xl font-bold mb-6 text-pink-500 text-center">
            Nos Informations
        </h1>

        <div class="info text-gray-700 leading-relaxed text-center">
            <p><b>Ouverture :</b> 17h30</p>
            <p><b>Téléphone :</b> 
               <a href="tel:+33660872911" class="text-pink-500 hover:underline">
                 +33 6 60 87 29 11
               </a>
            </p>
            <p>
               <b>Adresse :</b> Beauty Address,<br>
               Impasse de l’orée du bois 5, 25420 Dampierre-sur-le-Doubs
            </p>
        </div>
    </section>

</div>


<!-- TITRE -->
<h2 class="font-moragon text-2xl font-bold mb-4 text-pink-500 text-center">
  Localisation Beauty Address
</h2>

<!-- CARTE -->
<div id="map" class="w-full h-80 rounded-xl overflow-hidden shadow-md border border-gray-200"></div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
  // Coordonnées de Beauty Address
  const latitude = 47.47094;
  const longitude = 6.77450;

  // Création de la carte
  const map = L.map('map').setView([latitude, longitude], 16);

  // Fond de carte OpenStreetMap (gratuit)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
  }).addTo(map);

  // Icône rose personnalisée
  const pinkIcon = L.icon({
    iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png', 
    iconSize: [45, 45],  
    iconAnchor: [22, 45], 
    popupAnchor: [0, -45]
  });

  // Ajout du marqueur
  L.marker([latitude, longitude], { icon: pinkIcon })
    .addTo(map)
    .bindPopup("<b>Beauty Address</b><br>Impasse de l’orée du bois 5");
</script>





<?php include "includes/footer.php"; ?>
