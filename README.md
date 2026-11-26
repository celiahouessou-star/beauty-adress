# Beauty Adress — site e-commerce de soins capillaires

Site e-commerce réalisé dans le cadre de mon **Master 1 Produit et Service Multimédia**
(Université Marie et Louis Pasteur, Montbéliard) : conception de l'interface et développement complet.

🌐 **Site en ligne : https://beautyadress.infinityfreeapp.com**

👉 Portfolio : https://celiahouessou-star.github.io/portfolio/

## Fonctionnalités

**Côté client**
- Catalogue de produits par catégories, fiche produit avec galerie d'images
- Recherche instantanée (AJAX)
- Inscription / connexion, profil utilisateur
- Favoris, panier, validation de commande (e-mail de confirmation via PHPMailer)
- Prise de rendez-vous pour des soins (services)
- Formulaire de contact

**Dashboard administrateur** (`/admin`)
- Statistiques, gestion des produits (avec plusieurs images), catégories et services
- Suivi des commandes et changement de statut
- Rendez-vous et messages reçus

## Technologies
PHP 8 · MySQL / MariaDB (PDO) · Tailwind CSS · JavaScript · PHPMailer

## Installation en local (XAMPP)
1. Copier le dossier dans `C:\xampp\htdocs\`
2. Dans phpMyAdmin, créer la base `ecommerce_db` et importer `database/ecommerce_db.sql`
3. Copier `includes/config.example.php` en `includes/config.php` et adapter les identifiants si besoin
4. Ouvrir `http://localhost/<dossier>/`

Pour accéder au dashboard : créer un compte, puis passer son rôle à `admin`
dans la table `users` (phpMyAdmin).

> Les identifiants (base de données, SMTP) et les données personnelles de test
> ne sont pas publiés dans ce dépôt.
