<?php
/**
 * MODÈLE DE CONFIGURATION
 * 1. Copier ce fichier en "config.php" (dans le même dossier)
 * 2. Remplacer les valeurs par celles de votre hébergement
 * Le fichier config.php n'est jamais publié sur GitHub (.gitignore).
 */

// Base de données (valeurs par défaut de XAMPP en local)
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecommerce_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Envoi des e-mails de commande (facultatif : laisser vide pour désactiver)
// Exemple : compte de test Mailtrap (https://mailtrap.io)
define('SMTP_HOST', '');
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_PORT', 2525);
