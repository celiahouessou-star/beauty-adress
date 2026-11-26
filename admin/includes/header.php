<?php
/**
 * Fichier admin/includes/header.php
 * En-tête réutilisable pour toutes les pages d'administration
 */

// Vérification que l'utilisateur est admin
// Utilisation de __DIR__ pour obtenir le chemin absolu du répertoire actuel
require_once __DIR__ . '/../../includes/check_admin.php';

// Inclusion de la connexion à la base de données
require_once __DIR__ . '/../../includes/db.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Beauty Address</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* 
          Typographie identique à l'interface client
          Police Moragon pour le body et les titres
          Police Inter pour les textes
        */
        body {
            font-family: 'Moragon', sans-serif;
        }
        
        /* 
          Définition de la police personnalisée Moragon
          Chemin relatif depuis admin/includes/ vers fonts/
        */
        @font-face {
            font-family: 'Moragon';
            src: url('../../fonts/Moragon-light-Italic.ttf') format('truetype');
            font-weight: light;
            font-style: italic;
        }
        
        /* 
          Classe utilitaire pour utiliser la police Moragon
          Utilisée pour les titres et éléments importants
        */
        .font-moragon {
            font-family: 'Moragon', serif;
        }
        
        /* 
          Classe utilitaire pour utiliser la police Inter
          Utilisée pour les textes, labels, tableaux, etc.
        */
        .font-inter {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header Admin -->
    <!-- 
      Header avec fond blanc identique à l'interface client
      Style cohérent avec le reste du site
    -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo et titre -->
                <!-- 
                  Logo identique à celui utilisé dans l'interface client
                  Même taille et style pour la cohérence visuelle
                -->
                <div class="flex items-center gap-4">
                    <a href="index.php" class="flex items-center gap-3">
                        <!-- 
                          Logo identique à celui utilisé dans l'interface client
                          Chemin relatif depuis admin/ vers assets/logo.png
                          Utilisation de ../assets/logo.png car on est dans admin/
                        -->
                        <img src="../assets/logo.png" alt="Logo" class="w-14 h-14 object-contain">
                        <h1 class="font-moragon text-2xl font-bold text-gray-800">Administration</h1>
                    </a>
                </div>
                
                <!-- Navigation et actions -->
                <div class="flex items-center gap-4">
                    <span class="font-inter text-sm text-gray-700">
                        Connecté en tant que : <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                    </span>
                    <a href="../index.php?admin=1" 
                       class="font-inter px-4 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition text-sm">
                        Voir le site
                    </a>
                    <a href="../logout.php" 
                       class="font-inter px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition text-sm">
                        Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Navigation Admin -->
    <nav class="bg-white shadow-md border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex space-x-8">
                <a href="index.php" 
                   class="font-moragon py-4 px-2 border-b-2 border-transparent hover:border-pink-500 hover:text-pink-600 transition <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'border-pink-500 text-pink-600' : 'text-gray-700' ?>">
                    Dashboard
                </a>
                <a href="products.php" 
                   class="font-moragon py-4 px-2 border-b-2 border-transparent hover:border-pink-500 hover:text-pink-600 transition <?= basename($_SERVER['PHP_SELF']) == 'products.php' || basename($_SERVER['PHP_SELF']) == 'product_add.php' || basename($_SERVER['PHP_SELF']) == 'product_edit.php' ? 'border-pink-500 text-pink-600' : 'text-gray-700' ?>">
                    Produits
                </a>
                <a href="categories.php" 
                   class="font-moragon py-4 px-2 border-b-2 border-transparent hover:border-pink-500 hover:text-pink-600 transition <?= basename($_SERVER['PHP_SELF']) == 'categories.php' || basename($_SERVER['PHP_SELF']) == 'category_add.php' || basename($_SERVER['PHP_SELF']) == 'category_edit.php' ? 'border-pink-500 text-pink-600' : 'text-gray-700' ?>">
                    Catégories
                </a>
                <a href="services.php" 
                   class="font-moragon py-4 px-2 border-b-2 border-transparent hover:border-pink-500 hover:text-pink-600 transition <?= basename($_SERVER['PHP_SELF']) == 'services.php' || basename($_SERVER['PHP_SELF']) == 'service_add.php' || basename($_SERVER['PHP_SELF']) == 'service_edit.php' ? 'border-pink-500 text-pink-600' : 'text-gray-700' ?>">
                    Prestations
                </a>
                <a href="appointments.php" 
                   class="font-moragon py-4 px-2 border-b-2 border-transparent hover:border-pink-500 hover:text-pink-600 transition <?= basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'border-pink-500 text-pink-600' : 'text-gray-700' ?>">
                    Rendez-vous
                </a>
                <a href="orders.php" 
                   class="font-moragon py-4 px-2 border-b-2 border-transparent hover:border-pink-500 hover:text-pink-600 transition <?= basename($_SERVER['PHP_SELF']) == 'orders.php' || basename($_SERVER['PHP_SELF']) == 'order_view.php' ? 'border-pink-500 text-pink-600' : 'text-gray-700' ?>">
                    Commandes
                </a>
                <a href="messages.php" 
                   class="font-moragon py-4 px-2 border-b-2 border-transparent hover:border-pink-500 hover:text-pink-600 transition <?= basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'border-pink-500 text-pink-600' : 'text-gray-700' ?>">
                    Messages
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Contenu principal -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

