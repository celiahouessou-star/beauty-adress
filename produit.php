<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclusion du fichier pour gérer le paramètre admin
require_once 'includes/admin_param.php';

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
include 'includes/db.php';

// Vérifier si l'ID existe
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p class='text-center text-red-500 mt-10'>Produit introuvable.</p>";
    exit;
}

$id = intval($_GET['id']);

// Récupération du produit
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<p class='text-center text-red-500 mt-10'>Ce produit n'existe pas.</p>";
    exit;
}

// Construction du chemin image principale
$imagePath = "assets/img/" . $product['image'];

// Récupération des images supplémentaires
$additionalImages = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY display_order ASC, id ASC");
    $stmt->execute([$id]);
    $additionalImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Si la table n'existe pas encore, on continue sans erreur
    $additionalImages = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> - Beauty Address</title>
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
        Style identique au header standard pour la cohérence
      -->
      <a href="cart.php<?= $adminParam ?>" class="relative p-3 border rounded-lg bg-white transition
            <?= $cartCount > 0
              ? 'text-pink-500 border-pink-300 bg-pink-50'
              : 'text-black border-gray-300 hover:bg-pink-100' ?>" title="Panier">
          <!-- Icône panier -->
          🛒
          <!-- Badge compteur : affiché uniquement si le panier contient des articles -->
          <?php if ($cartCount > 0): ?>
              <span class="absolute -top-2 -right-2 bg-pink-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full">
                  <?= $cartCount ?>
              </span>
          <?php endif; ?>
      </a>
      
       <!-- Compte -->
      <a href="login.php<?= $adminParam ?>" class="p-3 border rounded-lg hover:bg-pink-100" title="Compte">👤</a>
    </div>

  </div>
</header>


<main class="max-w-7xl mx-auto px-6 py-12">

    <!-- Message de confirmation d'ajout au panier -->
    <?php if (isset($_SESSION['cart_message'])): ?>
        <div id="cartMessage" 
             class="mx-auto mb-6 w-full md:w-2/3 text-center 
                    bg-green-100 text-green-800 font-inter py-3 px-4 rounded-lg 
                    shadow-lg opacity-0 transition-opacity duration-700 border border-green-300">
            <?= htmlspecialchars($_SESSION['cart_message']) ?>
        </div>
        <script>
            // Animation d'apparition et disparition du message
            const cartMsg = document.getElementById("cartMessage");
            setTimeout(() => { cartMsg.classList.remove("opacity-0"); }, 100);
            setTimeout(() => { cartMsg.classList.add("opacity-0"); }, 3000);
            setTimeout(() => { cartMsg.style.display = "none"; }, 3800);
        </script>
        <?php unset($_SESSION['cart_message']); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
    
        <!-- IMAGES PRODUIT -->
        <div class="flex flex-col gap-4">
            <!-- Image principale -->
            <div class="flex justify-center">
                <img id="mainProductImage" src="<?= $imagePath ?>" 
                     alt="<?= $product['name'] ?>"
                     class="w-full max-w-md h-auto rounded-xl shadow cursor-pointer"
                     onerror="this.src='assets/img/default.jpg';">
            </div>
            
            <!-- Galerie d'images supplémentaires (si disponibles) -->
            <?php if (!empty($additionalImages)): ?>
                <div class="grid grid-cols-4 gap-2 mt-4">
                    <!-- Miniature de l'image principale -->
                    <div class="relative">
                        <img src="<?= $imagePath ?>" 
                             alt="Image principale"
                             class="w-full h-20 object-cover rounded-md border-2 border-pink-500 cursor-pointer hover:opacity-75 transition"
                             onclick="changeMainImage('<?= $imagePath ?>', this)"
                             onerror="this.src='assets/img/default.jpg';">
                    </div>
                    <!-- Miniatures des images supplémentaires -->
                    <?php foreach ($additionalImages as $img): ?>
                        <div class="relative">
                            <img src="<?= htmlspecialchars($img['image_path']) ?>" 
                                 alt="Image supplémentaire"
                                 class="w-full h-20 object-cover rounded-md border-2 border-gray-300 cursor-pointer hover:opacity-75 hover:border-pink-500 transition"
                                 onclick="changeMainImage('<?= htmlspecialchars($img['image_path']) ?>', this)"
                                 onerror="this.src='assets/img/default.jpg';">
                        </div>
                    <?php endforeach; ?>
                </div>
                <script>
                    // Fonction pour changer l'image principale au clic sur une miniature
                    function changeMainImage(imagePath, clickedElement) {
                        // Mise à jour de l'image principale
                        document.getElementById('mainProductImage').src = imagePath;
                        
                        // Mise à jour des bordures (retirer la bordure rose de toutes les miniatures)
                        document.querySelectorAll('.grid.grid-cols-4 img').forEach(img => {
                            img.classList.remove('border-pink-500');
                            img.classList.add('border-gray-300');
                        });
                        
                        // Ajouter la bordure rose à l'image cliquée
                        clickedElement.classList.remove('border-gray-300');
                        clickedElement.classList.add('border-pink-500');
                    }
                </script>
            <?php endif; ?>
        </div>

        <!-- INFOS PRODUIT -->
        <div>
            <h1 class="font-moragon text-4xl mb-3 text-gray-800">
                <?= $product['name'] ?>
            </h1>

            <p class="text-3xl font-bold text-pink-500 mb-4">
                <?= number_format($product['price'], 2) ?> €
            </p>

            <!-- ÉTOILES SIMPLES -->
            <div class="flex items-center mb-6">
                <span class="text-yellow-400 text-xl">★★★★★</span>
                <span class="text-gray-500 ml-2">(287 avis)</span>
            </div>

            <!-- QUANTITÉ -->
            <div class="flex items-center gap-4 mb-6">
    <button id="minusBtn" class="w-10 h-10 border border-gray-400 rounded-full text-xl font-bold">
        –
    </button>

    <span id="quantity" class="text-xl font-inter">1</span>

    <button id="plusBtn" class="w-10 h-10 border border-gray-400 rounded-full text-xl font-bold">
        +
    </button>
</div>

<!-- Champ caché qui sera envoyé dans le formulaire -->
<input type="hidden" name="quantity" id="quantityInput" value="1">

<script>
    const minusBtn = document.getElementById("minusBtn");
    const plusBtn = document.getElementById("plusBtn");
    const quantitySpan = document.getElementById("quantity");
    const quantityInput = document.getElementById("quantityInput");

    let qty = 1;

    plusBtn.addEventListener("click", () => {
        qty++;
        quantitySpan.textContent = qty;
        quantityInput.value = qty;
    });

    minusBtn.addEventListener("click", () => {
        if (qty > 1) {
            qty--;
            quantitySpan.textContent = qty;
            quantityInput.value = qty;
            // Mise à jour du lien "Ajouter au panier" avec la nouvelle quantité
            updateAddToCartLink();
        }
    });
    
    plusBtn.addEventListener("click", () => {
        // Mise à jour du lien "Ajouter au panier" avec la nouvelle quantité
        updateAddToCartLink();
    });
    
    // Fonction pour mettre à jour le lien "Ajouter au panier" avec la quantité actuelle
    function updateAddToCartLink() {
        const addToCartLink = document.getElementById("addToCartLink");
        if (addToCartLink) {
            const productId = <?= $product['id'] ?>;
            const quantity = qty;
            addToCartLink.href = `add_to_cart.php?id=${productId}&quantity=${quantity}&return=produit.php?id=${productId}`;
        }
    }
    
    // Mise à jour initiale du lien
    updateAddToCartLink();
</script>


            <!-- Ajouter au panier -->
            <!-- 
              Le lien est mis à jour dynamiquement par JavaScript pour inclure la quantité sélectionnée
              L'ID du lien permet de le mettre à jour quand la quantité change
            -->
            <a id="addToCartLink" 
               href="add_to_cart.php?id=<?= $product['id'] ?>&quantity=1&return=produit.php?id=<?= $product['id'] ?>"
               class="inline-block bg-black text-white font-inter text-lg px-8 py-3 rounded-full hover:bg-pink-500 transition">
                Ajouter au panier
            </a>

        </div>
    </div>

    <!-- ONGLET DESCRIPTION / UTILISATION -->
    <div class="mt-16">

        <!-- Onglets -->
        <div class="flex border-b border-gray-300 mb-6">

            <button id="tab-description"
                class="tab-button font-inter px-6 py-3 border-b-2 border-pink-500 text-pink-500">
                Description
            </button>

            <button id="tab-utilisation"
                class="tab-button font-inter px-6 py-3 text-gray-500 hover:text-pink-500">
                Utilisation
            </button>
        </div>

        <!-- CONTENU : DESCRIPTION -->
        <div id="content-description" class="tab-content font-inter text-gray-700 leading-relaxed">
            <?= nl2br(htmlspecialchars($product['description'])) ?>
        </div>

        <!-- CONTENU : UTILISATION -->
        <div id="content-utilisation"
             class="tab-content font-inter text-gray-700 leading-relaxed hidden">
            <?= nl2br(htmlspecialchars($product['usage'] ?? "Aucune information disponible.")) ?>
        </div>

    </div>

    <div class="mt-10">
        <a class="text-pink-500 hover:underline" href="produits.php">← Retour aux produits</a>
    </div>

</main>

<!-- Script des onglets -->
<script>
    const tabDescription = document.getElementById("tab-description");
    const tabUtilisation = document.getElementById("tab-utilisation");

    const contentDescription = document.getElementById("content-description");
    const contentUtilisation = document.getElementById("content-utilisation");

    tabDescription.addEventListener("click", () => {
        tabDescription.classList.add("border-pink-500", "text-pink-500");
        tabUtilisation.classList.remove("border-pink-500", "text-pink-500");

        contentDescription.classList.remove("hidden");
        contentUtilisation.classList.add("hidden");
    });

    tabUtilisation.addEventListener("click", () => {
        tabUtilisation.classList.add("border-pink-500", "text-pink-500");
        tabDescription.classList.remove("border-pink-500", "text-pink-500");

        contentUtilisation.classList.remove("hidden");
        contentDescription.classList.add("hidden");
    });
</script>

<!-- ============================================
     SECTION FAQ
     ============================================ -->
<!-- 
  Section FAQ identique à celle de la page d'accueil et de la page produits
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

<?php include 'includes/footer.php'; ?>

</body>
</html>
