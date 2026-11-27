<?php
/**
 * Page produits.php
 * Affiche le catalogue de produits avec système de filtres
 * Filtres disponibles : catégorie (sidebar), prix, ordre alphabétique
 */

// Démarrage de la session PHP pour gérer les favoris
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
        // Cela permet d'afficher le nombre total d'articles (ex: 2x produit A + 3x produit B = 5 articles)
        if (isset($item['quantity'])) {
            $cartCount += (int)$item['quantity'];
        }
    }
}

// Inclusion de la connexion à la base de données
include 'includes/db.php'; 

// ============================================
// RÉCUPÉRATION DES PARAMÈTRES DE FILTRAGE
// ============================================

// Récupération du filtre catégorie depuis l'URL (GET)
// Si aucune catégorie n'est sélectionnée, $categoryFilter sera NULL
$categoryFilter = isset($_GET['category']) && $_GET['category'] !== '' 
    ? (int)$_GET['category'] 
    : null;

// Récupération du filtre de tri par prix depuis l'URL
// Valeurs possibles : 'price_asc' (prix croissant), 'price_desc' (prix décroissant), ou NULL
$priceSort = isset($_GET['price_sort']) ? $_GET['price_sort'] : null;

// Récupération du filtre de tri alphabétique depuis l'URL
// Valeurs possibles : 'name_asc' (A-Z), 'name_desc' (Z-A), ou NULL
$nameSort = isset($_GET['name_sort']) ? $_GET['name_sort'] : null;

// ============================================
// CONSTRUCTION DE LA REQUÊTE SQL DYNAMIQUE
// ============================================

// Base de la requête SQL : récupération des produits avec leur catégorie
// LEFT JOIN permet d'afficher les produits même s'ils n'ont pas de catégorie
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id";

// Tableau pour stocker les conditions WHERE (filtres)
$conditions = [];
// Tableau pour stocker les paramètres à lier (sécurité contre les injections SQL)
$params = [];

// Ajout du filtre par catégorie si une catégorie est sélectionnée
if ($categoryFilter !== null) {
    $conditions[] = "p.category_id = ?";
    $params[] = $categoryFilter;
}

// Ajout des conditions WHERE si des filtres sont appliqués
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

// Détermination de l'ordre de tri (ORDER BY)
// Priorité : 1) Tri alphabétique, 2) Tri par prix, 3) Par défaut (ID décroissant)
$orderBy = "ORDER BY p.id DESC"; // Tri par défaut

if ($nameSort === 'name_asc') {
    // Tri alphabétique A-Z
    $orderBy = "ORDER BY p.name ASC";
} elseif ($nameSort === 'name_desc') {
    // Tri alphabétique Z-A
    $orderBy = "ORDER BY p.name DESC";
} elseif ($priceSort === 'price_asc') {
    // Tri par prix croissant (du moins cher au plus cher)
    $orderBy = "ORDER BY p.price ASC";
} elseif ($priceSort === 'price_desc') {
    // Tri par prix décroissant (du plus cher au moins cher)
    $orderBy = "ORDER BY p.price DESC";
}

// Ajout de l'ordre de tri à la requête
$sql .= " " . $orderBy;

// Préparation et exécution de la requête avec les paramètres
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
// Récupération de tous les produits filtrés
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ============================================
// RÉCUPÉRATION DES CATÉGORIES POUR LE FILTRE LATÉRAL
// ============================================

// Requête pour récupérer toutes les catégories avec le nombre de produits par catégorie
// COUNT permet de compter combien de produits appartiennent à chaque catégorie
$categoriesQuery = "SELECT c.id, c.name, COUNT(p.id) as product_count 
                     FROM categories c 
                     LEFT JOIN products p ON c.id = p.category_id 
                     GROUP BY c.id, c.name 
                     ORDER BY c.name ASC";
$categoriesStmt = $pdo->query($categoriesQuery);
$categories = $categoriesStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Beauty Adress - Produits</title>
  <!-- Chargement de Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Chargement de la police Google Fonts Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* Style de base pour le body avec la police Moragon */
    body {
      font-family: 'Moragon', sans-serif;
    }

    /* Définition de la police personnalisée Moragon */
    @font-face {
      font-family: 'Moragon';
      src: url('fonts/Moragon-light-Italic.ttf') format('truetype');
      font-weight: light;
      font-style: italic;
    }

    /* Classe utilitaire pour utiliser la police Moragon */
    .font-moragon {
      font-family: 'Moragon', serif;
    }

    /* Classe utilitaire pour utiliser la police Inter */
    .font-inter {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-50">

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
      <?php if ($adminParam): ?>
        <input type="hidden" name="admin" value="1">
      <?php endif; ?>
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
        
        // Récupération du paramètre admin de l'URL pour le préserver dans les liens
        const urlParams = new URLSearchParams(window.location.search);
        const adminParam = urlParams.get('admin') === '1' ? '&admin=1' : '';
        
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
              <a href="produit.php?id=${product.id}${adminParam}" 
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
      <a href="favoris.php<?= $adminParam ?>" class="relative p-3 border rounded-lg bg-white transition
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


    <main class="max-w-7xl mx-auto px-6 py-12">
        
        <!-- TITRE PRINCIPAL -->
        <h1 class="font-moragon text-4xl text-center text-pink-500 font-bold mb-6">
            Nos Produits
        </h1>

        <!-- ============================================
             MESSAGE DE CONFIRMATION D'AJOUT AU PANIER
             ============================================ -->
        <?php if (isset($_SESSION['cart_message'])): ?>
            <div 
                id="cartMessage" 
                class="mx-auto mb-6 w-full md:w-1/2 text-center 
                       bg-green-100 border border-green-400 text-green-700 font-inter py-3 px-4 rounded-lg 
                       shadow-lg opacity-0 transition-opacity duration-700"
            >
                <!-- Affichage du message de confirmation -->
                <?= htmlspecialchars($_SESSION['cart_message']) ?>
            </div>

            <script>
                /**
                 * Script pour afficher le message de confirmation avec animation
                 * Le message apparaît en fondu (fade-in) puis disparaît automatiquement
                 */
                const cartMsg = document.getElementById("cartMessage");

                // Fade-in : apparition du message après un court délai
                setTimeout(() => {
                    cartMsg.classList.remove("opacity-0");
                }, 100);

                // Fade-out : disparition du message après 3 secondes
                setTimeout(() => {
                    cartMsg.classList.add("opacity-0");
                }, 3000);

                // Suppression complète du message du DOM après l'animation
                setTimeout(() => {
                    cartMsg.style.display = "none";
                }, 3800);
            </script>

            <?php 
            // Suppression du message de la session après affichage
            // Cela évite que le message réapparaisse au rafraîchissement de la page
            unset($_SESSION['cart_message']); 
            ?>
        <?php endif; ?>

        <!-- ============================================
             FILTRES HORIZONTAUX (Prix et Ordre alphabétique)
             Positionnés juste sous le titre
             ============================================ -->
        <div class="mb-8 flex flex-wrap items-center justify-center gap-4 font-inter">
            
            <!-- FILTRE PAR PRIX -->
            <div class="flex items-center gap-2">
                <label for="price_sort" class="text-sm font-medium text-gray-700">
                    Trier par prix :
                </label>
                <select 
                    id="price_sort" 
                    name="price_sort" 
                    onchange="applyFilters()"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                >
                    <!-- Option par défaut : aucun tri par prix -->
                    <option value="" <?= $priceSort === null ? 'selected' : '' ?>>Par défaut</option>
                    <!-- Option : prix croissant (du moins cher au plus cher) -->
                    <option value="price_asc" <?= $priceSort === 'price_asc' ? 'selected' : '' ?>>Prix croissant</option>
                    <!-- Option : prix décroissant (du plus cher au moins cher) -->
                    <option value="price_desc" <?= $priceSort === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                </select>
            </div>

            <!-- FILTRE PAR ORDRE ALPHABÉTIQUE -->
            <div class="flex items-center gap-2">
                <label for="name_sort" class="text-sm font-medium text-gray-700">
                    Trier par nom :
                </label>
                <select 
                    id="name_sort" 
                    name="name_sort" 
                    onchange="applyFilters()"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-400"
                >
                    <!-- Option par défaut : aucun tri alphabétique -->
                    <option value="" <?= $nameSort === null ? 'selected' : '' ?>>Par défaut</option>
                    <!-- Option : ordre alphabétique A-Z -->
                    <option value="name_asc" <?= $nameSort === 'name_asc' ? 'selected' : '' ?>>A-Z</option>
                    <!-- Option : ordre alphabétique Z-A -->
                    <option value="name_desc" <?= $nameSort === 'name_desc' ? 'selected' : '' ?>>Z-A</option>
                </select>
            </div>

            <!-- BOUTON RÉINITIALISER LES FILTRES -->
            <a 
                href="produits.php" 
                class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 transition"
            >
                Réinitialiser
            </a>
        </div>

        <!-- ============================================
             CONTENEUR PRINCIPAL : Sidebar + Grille produits
             ============================================ -->
        <div class="flex flex-col lg:flex-row gap-6">
            
            <!-- ============================================
                 SIDEBAR LATÉRALE : FILTRE PAR CATÉGORIE
                 ============================================ -->
            <!-- 
              Sidebar avec largeur modérée (lg:w-80 = 320px sur grands écrans)
              suffisante pour les noms de catégories sans prendre trop de place
              flex-shrink-0 empêche la sidebar de rétrécir
              min-w-[240px] garantit une largeur minimale même sur petits écrans
            -->
            <aside class="lg:w-80 min-w-[240px] flex-shrink-0">
                <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                    <!-- Titre de la sidebar -->
                    <h2 class="font-moragon text-xl font-bold text-pink-500 mb-4">
                        Catégories
                    </h2>
                    
                    <!-- Liste des catégories avec liens de filtrage -->
                    <ul class="space-y-2">
                        <!-- Option "Toutes les catégories" pour réinitialiser le filtre -->
                        <li>
                            <a 
                                href="produits.php<?= 
                                    // Conservation des autres filtres (prix, nom) lors du clic sur "Toutes"
                                    ($priceSort ? '&price_sort=' . urlencode($priceSort) : '') . 
                                    ($nameSort ? '&name_sort=' . urlencode($nameSort) : '')
                                ?>" 
                                class="block px-3 py-2 rounded-lg transition whitespace-nowrap <?= 
                                    // Mise en évidence si aucune catégorie n'est sélectionnée
                                    $categoryFilter === null 
                                        ? 'bg-pink-100 text-pink-600 font-inter' 
                                        : 'text-gray-700 hover:bg-gray-100'
                                ?>"
                            >
                                Toutes les catégories
                            </a>
                        </li>
                        
                        <!-- Boucle pour afficher chaque catégorie -->
                        <?php foreach ($categories as $category): ?>
                            <li>
                                <a 
                                    href="produits.php?category=<?= (int)$category['id'] ?><?= 
                                        // Conservation des autres filtres lors du clic sur une catégorie
                                        ($priceSort ? '&price_sort=' . urlencode($priceSort) : '') . 
                                        ($nameSort ? '&name_sort=' . urlencode($nameSort) : '')
                                    ?>" 
                                    class="font-inter block px-3 py-2 rounded-lg transition whitespace-nowrap <?= 
                                        // Mise en évidence de la catégorie sélectionnée
                                        $categoryFilter === (int)$category['id'] 
                                            ? 'bg-pink-100 text-pink-600' 
                                            : 'text-gray-700 hover:bg-gray-100'
                                    ?>"
                                >
                                    <!-- Nom de la catégorie avec compteur de produits -->
                                    <!-- whitespace-nowrap empêche le texte de se couper sur plusieurs lignes -->
                                    <?= htmlspecialchars($category['name']) ?> 
                                    <span class="font-inter text-xs text-gray-500 ml-2">
                                        (<?= (int)$category['product_count'] ?>)
                                    </span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>

            <!-- ============================================
                 GRILLE DES PRODUITS
                 ============================================ -->
            <div class="flex-1">
                <!-- Affichage du nombre de produits trouvés -->
                <p class="font-inter text-gray-600 mb-4">
                    <?= count($products) ?> produit<?= count($products) > 1 ? 's' : '' ?> trouvé<?= count($products) > 1 ? 's' : '' ?>
                </p>

                <!-- Grille responsive des produits -->
                <div class="font-inter grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php
                    // Boucle pour afficher chaque produit
                    foreach ($products as $product):
                        // Vérification si le produit est dans les favoris de la session
                        $isFav = isset($_SESSION['favorites'][$product['id']]);
                    ?>
                        <!-- Carte produit -->
                        <!-- 
                          Effet de zoom au survol : scale-105 agrandit la carte de 5% au survol
                          transition-all permet une animation fluide de toutes les propriétés
                          overflow-hidden empêche le contenu de déborder lors du zoom
                        -->
                        <div class="bg-white shadow rounded-lg p-4 hover:shadow-lg transition-all duration-300 hover:scale-105 overflow-hidden">
                            <!-- 
                              Lien englobant : rend toute la zone (image, titre, description, prix)
                              cliquable pour accéder à la page détail du produit.
                            -->
                            <a 
                                href="produit.php?id=<?= (int)$product['id'] ?><?= $adminParam ? str_replace('?', '&', $adminParam) : '' ?>"
                                class="block cursor-pointer group"
                                title="Voir le détail du produit"
                            >
                            <!-- Image du produit -->
                                <!-- 
                                  Effet de zoom sur l'image au survol de la carte
                                  scale-110 agrandit l'image de 10% pour un effet plus prononcé
                                  transition-transform pour une animation fluide
                                -->
                            <img 
                                src="assets/img/<?= htmlspecialchars($product['image']) ?>"
                                    class="w-full h-40 object-cover rounded-md transition-transform duration-300 group-hover:scale-110"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                            >

                            <!-- Nom du produit -->
                            <h2 class="font-inter text-lg font-semibold mb-2 mt-3">
                                <?= htmlspecialchars($product['name']) ?>
                            </h2>

                            <!-- Description tronquée (50 premiers caractères) -->
                            <p class="font-inter text-gray-600 text-sm mb-2">
                                <?= htmlspecialchars(substr($product['description'], 0, 50)) ?>...
                            </p>

                            <!-- Catégorie du produit (si disponible) -->
                            <?php if (!empty($product['category_name'])): ?>
                                <p class="font-inter text-xs text-pink-500 mb-2">
                                    <?= htmlspecialchars($product['category_name']) ?>
                                </p>
                            <?php endif; ?>

                            <!-- Prix du produit formaté en euros -->
                            <p class="font-inter font-bold text-lg mt-2">
                                <?= number_format((float)$product['price'], 2, ',', ' ') ?> €
                            </p>
                            </a>

                            <!-- Actions : Ajouter au panier et Ajouter aux favoris -->
                            <div class="flex items-center justify-end mt-3">
                                <!-- Conteneur pour les icônes d'actions (panier et favoris) -->
                                <div class="flex items-center gap-3">
                                    <!-- Lien "Ajouter au panier" avec icône panier + -->
                                    <!-- 
                                      Bouton circulaire avec icône panier et symbole +
                                      Permet d'ajouter directement le produit au panier
                                    -->
                                <a 
                                        href="add_to_cart.php?id=<?= (int)$product['id'] ?>"
                                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 hover:bg-pink-100 text-gray-600 hover:text-pink-500 transition hover:scale-110"
                                        title="Ajouter au panier"
                                >
                                        <!-- Icône panier -->
                                        <span class="text-lg">🛒</span>
                                        <!-- Symbole + en petit en bas à droite -->
                                        <span class="absolute -bottom-1 -right-1 text-xs font-bold text-pink-500 bg-white rounded-full w-4 h-4 flex items-center justify-center border border-pink-300">
                                            +
                                        </span>
                                </a>

                                <!-- Lien "Ajouter aux favoris" avec icône cœur -->
                                <a 
                                    href="add_favorite.php?id=<?= (int)$product['id'] ?>"
                                    class="favorite-link text-2xl transition <?= 
                                        // Couleur différente si le produit est déjà en favoris
                                        $isFav ? 'text-pink-500' : 'text-gray-400 hover:text-pink-400'
                                    ?>"
                                    data-product-id="<?= (int)$product['id'] ?>"
                                    data-is-favorite="<?= $isFav ? '1' : '0' ?>"
                                    title="Ajouter aux favoris"
                                >
                                    ❤
                                </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Message si aucun produit n'est trouvé -->
                <?php if (empty($products)): ?>
                    <div class="text-center py-12">
                        <p class="font-inter text-gray-600 text-lg">
                            Aucun produit trouvé avec ces critères de recherche.
                        </p>
                        <a 
                            href="produits.php" 
                            class="inline-block mt-4 bg-pink-300 text-white px-6 py-2 rounded-lg hover:bg-pink-500 transition"
                        >
                            Voir tous les produits
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- ============================================
         SCRIPT JAVASCRIPT POUR APPLIQUER LES FILTRES
         ============================================ -->
    <script>
        /**
         * Fonction pour appliquer les filtres de tri (prix et nom)
         * Cette fonction est appelée automatiquement quand l'utilisateur change
         * la valeur d'un des selects de tri
         */
        function applyFilters() {
            // Récupération des valeurs des selects
            const priceSort = document.getElementById('price_sort').value;
            const nameSort = document.getElementById('name_sort').value;
            
            // Récupération de la catégorie depuis l'URL actuelle (si présente)
            const urlParams = new URLSearchParams(window.location.search);
            const category = urlParams.get('category') || '';
            
            // Construction de la nouvelle URL avec tous les paramètres
            let newUrl = 'produits.php?';
            const params = [];
            
            // Ajout de la catégorie si elle existe
            if (category) {
                params.push('category=' + encodeURIComponent(category));
            }
            
            // Ajout du tri par prix si sélectionné
            if (priceSort) {
                params.push('price_sort=' + encodeURIComponent(priceSort));
            }
            
            // Ajout du tri par nom si sélectionné
            if (nameSort) {
                params.push('name_sort=' + encodeURIComponent(nameSort));
            }
            
            // Redirection vers la nouvelle URL avec les filtres
            window.location.href = newUrl + params.join('&');
        }
    </script>

    <!-- ============================================
         SECTION FAQ
         ============================================ -->
    <!-- 
      Section FAQ identique à celle de la page d'accueil
      Affiche les questions fréquentes avec un système d'accordéon
      (dépliable/repliable) pour une meilleure lisibilité
    -->
    <section id="faq" class="max-w-4xl mx-auto py-16 px-6">
      <!-- Titre de la section FAQ -->
      <h2 class="text-3xl text-pink-500 font-bold font-moragon text-center mb-10">
        Foire aux Questions (FAQ)
      </h2>

      <!-- Conteneur des questions avec espacement vertical -->
      <div class="space-y-4">

        <!-- Question 1 : Types de cheveux -->
        <!-- 
          L'élément <details> permet de créer un accordéon natif
          L'attribut open permet d'ouvrir par défaut (optionnel)
        -->
        <details class="border border-gray-200 rounded-xl p-4 group">
          <!-- 
            <summary> : élément cliquable qui affiche la question
            group-open:rotate-180 : rotation de la flèche quand l'accordéon est ouvert
          -->
          <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
            A quels types de cheveux vos produits conviennent-ils ?
            <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <!-- Réponse affichée quand l'accordéon est ouvert -->
          <p class="font-inter mt-3 text-gray-600">
            Nos produits conviennent aux cheveux bouclés, frisés et crépus. Ils hydratent et nourrissent en profondeur.
          </p>
        </details>

        <!-- Question 2 : Délai de livraison -->
        <details class="border border-gray-200 rounded-xl p-4 group">
          <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
            En combien de temps ma commande est-elle livrée ?
            <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <p class="font-inter mt-3 text-gray-600">
            Les commandes sont livrées en 48h à 72h en France métropolitaine.
          </p>
        </details>

        <!-- Question 3 : Produits naturels -->
        <details class="border border-gray-200 rounded-xl p-4 group">
          <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
            Vos produits sont-ils naturels ?
            <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <p class="font-inter mt-3 text-gray-600">
            Ils sont composés à plus de 95% d'ingrédients naturels, sans parabènes ni silicones.
          </p>
        </details>

        <!-- Question 4 : Retour de produits -->
        <details class="border border-gray-200 rounded-xl p-4 group">
          <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
            Puis-je retourner un produit ?
            <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <p class="font-inter mt-3 text-gray-600">
            Oui, tout produit non ouvert peut être renvoyé sous 30 jours.
          </p>
        </details>

        <!-- Question 5 : Contact -->
        <details class="border border-gray-200 rounded-xl p-4 group">
          <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
            Comment vous contacter ?
            <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <p class="font-inter mt-3 text-gray-600">
            Via notre formulaire de contact ou sur Instagram. Réponse sous 24h.
          </p>
        </details>

      </div>
    </section>

    <?php include "includes/footer.php"; ?>

</body>
</html>
