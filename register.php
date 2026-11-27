<?php 
  
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification et mise à jour du rôle utilisateur
require_once 'includes/check_user_role.php';

// PRÉSERVATION DU PARAMÈTRE ADMIN DANS LES LIENS
require_once 'includes/admin_param.php';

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
$success_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Vérifier si les mots de passe correspondent
    if ($password !== $confirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {

        // Vérifier si l'email existe déjà
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "Cet email est déjà utilisé. Veuillez en choisir un autre.";
        } else {

            // Hasher le mot de passe
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Insérer utilisateur
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->execute([$name, $email, $passwordHash]);
            
        $success_message = "
            <div id='successBox' class='text-green-700 bg-green-100 border border-green-300 p-4 rounded-lg text-center mb-6'>
                🎉 Votre compte a été créé avec succès 💗 Vous pouvez maintenant vous connecter!<br>Redirection en cours...
            </div>

            <script>
                setTimeout(function() {
                    window.location.href = 'login.php';
                }, 3000);
            </script>
        ";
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
    body { font-family: 'Moragon', sans-serif; }

    @font-face {
      font-family: 'Moragon';
      src: url('fonts/Moragon-light-Italic.ttf') format('truetype');
      font-weight: light;
      font-style: italic;
    }

    .font-moragon { font-family: 'Moragon', serif; }
    .font-inter { font-family: 'Inter', sans-serif; }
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
      
       <!-- Compte -->
      <a href="login.php" class="p-3 border rounded-lg hover:bg-pink-100" title="Compte">👤</a>
    </div>

  </div>
</header>


<div class="min-h-screen flex">
  <div class="hidden lg:block w-1/2 relative">
    <img src="assets/banniere.jpg" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-r from-pink-300/40 via-pink-400/30 to-transparent"></div>
    <div class="absolute inset-0 flex items-center justify-center">
      <h2 class="text-4xl text-white font-bold text-center px-6">
        Rejoignez la communauté<br> Beauty Adress
      </h2>
    </div>
  </div>

  <div class="flex items-center justify-center w-full lg:w-1/2 p-10">
    <div class="bg-white shadow-xl rounded-2xl p-10 w-full max-w-md">

      <h1 class="font-moragon text-4xl text-pink-500 text-center mb-10">Créer un compte</h1>

      <!-- AFFICHAGE DU MESSAGE -->
      <?php if (!empty($success_message)) echo $success_message; ?>

      <form action="register.php" method="POST" class="space-y-6">

        <!-- Nom -->
        <div>
          <label class="block text-sm font-inter text-gray-700 mb-1">Nom complet</label>
          <input type="text" name="name" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-400">
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-inter text-gray-700 mb-1">Adresse e-mail</label>
          <input type="email" name="email" required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-pink-400">
        </div>

        <!-- Mot de passe -->
        <div class="relative">
            <label class="block text-sm font-inter text-gray-700 mb-1">Mot de passe</label>
            <input type="password" id="password" name="password" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:ring-2 focus:ring-pink-400">
            <span onclick="togglePassword('password', this)" class="absolute right-3 top-9 cursor-pointer">👁️</span>
        </div>

        <!-- Confirmation -->
        <div class="relative">
            <label class="block text-sm font-inter text-gray-700 mb-1">Confirmer le mot de passe</label>
            <input type="password" id="confirm_password" name="confirm_password" required
                class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:ring-2 focus:ring-pink-400">
            <span onclick="togglePassword('confirm_password', this)" class="absolute right-3 top-9 cursor-pointer">👁️</span>
        </div>

        <button type="submit"
          class="w-full bg-pink-300 text-white font-inter py-2 rounded-lg hover:bg-pink-500 transition">
          S'inscrire
        </button>

      </form>

      <p class="font-inter text-center text-sm text-gray-600 mt-6">
        Déjà un compte ?
        <a href="login.php" class="text-pink-500 hover:underline">Se connecter</a>
      </p>

    </div>
  </div>
</div>

<script>
function togglePassword(fieldId, iconElement) {
    const field = document.getElementById(fieldId);
    field.type = (field.type === "password") ? "text" : "password";
    iconElement.textContent = (field.type === "text") ? "🙈" : "👁️";
}
</script>

<?php include "includes/footer.php"; ?>
</body>
</html>
