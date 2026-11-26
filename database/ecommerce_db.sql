-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 18 déc. 2025 à 23:31
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ecommerce_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `service` varchar(255) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `appointments`
--

-- (données de démonstration retirées pour la publication)

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Shampoings & Soins lavants', 'Nettoyer en douceur vos cheveux '),
(2, 'Après-shampoings & Masques', 'Hydratation et réparation profonde'),
(5, 'Produits coiffants', 'Spray de finition pour  sublimer vos cheveux'),
(6, 'Accessoires', 'Bonnets, peignes afro et outils capillaires'),
(8, 'Huile, Beurre et Serum', 'Sceller l\'hydratation de vos cheveux');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'Nom du client qui envoie le message',
  `email` varchar(255) NOT NULL COMMENT 'Email du client pour la réponse',
  `subject` varchar(255) NOT NULL COMMENT 'Sujet du message',
  `message` text NOT NULL COMMENT 'Contenu du message',
  `is_read` tinyint(1) DEFAULT 0 COMMENT 'Indique si le message a été lu (1 = lu, 0 = non lu)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Date et heure d''envoi du message'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des messages envoyés par les clients via le formulaire de contact';

--
-- Déchargement des données de la table `messages`
--

-- (données de démonstration retirées pour la publication)

-- --------------------------------------------------------

--
-- Structure de la table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('en attente','payée','expédiée','livrée') DEFAULT 'en attente',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `orders`
--

-- (données de démonstration retirées pour la publication)

-- --------------------------------------------------------

--
-- Structure de la table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `order_items`
--

-- (données de démonstration retirées pour la publication)

-- --------------------------------------------------------

--
-- Structure de la table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`) VALUES
(1, 1, 'Shampoing clarifiant', 'Shampoing clarifiant sans sulfate pour protéger vos cheveux et les préparer aux soins', 55.00, 30, 'shampoing clarifiant.jpg', '2025-09-16 19:29:30'),
(2, 2, 'Masque de protection', 'Masque de protection ultra-nourrissant pour cheveux secs et abîmés', 60.00, 25, 'Masque de protection.jpg', '2025-09-16 19:29:30'),
(3, 8, 'Serum revitalisant', 'Hydrate, répare et protège vos cheveux en un seul geste. Ce sérum léger nourrit en profondeur, lisse les frisottis et redonne une brillance éclatante sans alourdir. Idéal pour tous types de cheveux, même colorés ou fragilisés.\r\n\r\nUtilisation : Appliquez quelques gouttes sur cheveux humides ou secs, en insistant sur les longueurs et pointes, sans rincer.', 65.00, 20, 'Serum revitalisant.jpg', '2025-11-19 09:12:21'),
(4, 5, 'Spray de finition', 'Soin de finition pour sublimer vos cheveux après vos soins. Rend les cheveux brillant, fort et soigneux. ', 40.00, 30, 'Spray de finition.jpg', '2025-11-19 09:21:30'),
(5, 6, 'Bonnet en satin', 'Le bonnet en satin c\'est ton allié dès la nuit tombée. Il préserve l\'hydratation, protège les longueurs et garde ta coiffure intacte jusqu\'au réveil.\r\n\r\nRéversible, ajustable et ultra-confortable, il s\'adapte à toutes les coupes !', 7.90, 50, '694190ac866e7.jpg', '2025-09-16 19:29:30'),
(9, 8, 'Serum Pousse', 'Favorise la pousse des cheveux. Rends les cheveux volumineux et fort.', 25.00, 20, '694295bac6ebb.jpeg', '2025-12-17 11:36:26'),
(10, 6, 'Brosse démêlante en Bambou', 'Une magnifique brosse démêlante en bambou. Détend la fibre capillaire et permet un démêlage efficace du cheveux sans les cassés.', 20.76, 45, '69429dab3ec89.jpg', '2025-12-17 12:10:19'),
(11, 8, 'Chantilly de mange', 'Cette chantilly rends les cheveux souple et permet de sceller l\'hydrations de vos cheveux tout en laissant une agréable odeur de mangue sur toute votre chevelure.', 20.30, 40, '69429f4da1e47.jpg', '2025-12-17 12:17:17'),
(12, 6, 'Chouchou en Satin', 'De beau chouchou en satin pour protéger vos cheveux.', 5.00, 100, '6942a04a2c6b5.jpg', '2025-12-17 12:21:30'),
(13, 6, 'Brosse démêlante et bouclante', 'Cette brosse permet de démêler vos cheveux tout en limitant la casse et favoriser la formation naturel de vos boucles.', 10.00, 50, '6942a34d569c3.jpg', '2025-12-17 12:34:21'),
(14, 6, 'Brosse bouclante', 'Une brosse qui vous permet de former de belle boucle après votre co wash.', 10.00, 50, '6942a4086bb49.jpg', '2025-12-17 12:37:28'),
(15, 6, 'Barrettes et Pinces', 'Un ensemble  de barrette et pince aesthétique pour sublimé et stylisé vos cheveux.', 10.00, 100, '6942a4aa8ce23.jpg', '2025-12-17 12:40:10'),
(16, 6, 'Kit entretient cheveux', 'Un ensemble de 3 accessoires composer: d\'une brosse démêlante, d\'une brosse massante  pour le cuir chevelue idéale pour favoriser la circulation sanguine et donc la pousse et pour finir un peigne à dent large pour styliser vos cheveux.', 15.00, 50, '6942a63fe65eb.jpg', '2025-12-17 12:46:55'),
(17, 1, 'Shampoing Hydratant', 'Ce shampoing hydrate en profondeur vos cheveux en les rendant plus doux et soigneux.', 20.00, 30, '6942a86c19ee0.jpg', '2025-12-17 12:56:12'),
(18, 2, 'Après Shampoing hydratant', 'Cet après shampoing hydrate vos cheveux tout en  les rendant doux épais et facile à démêler.', 20.00, 30, '6942a99b8b764.jpg', '2025-12-17 13:01:15'),
(19, 2, 'Après Shampoing OUAI', 'Conditioner revitalisant pour cheveux moyen. Idéale pour les cheveux abimés et cassants.', 30.00, 40, '6942aa7190c2f.jpg', '2025-12-17 13:04:49');

-- --------------------------------------------------------

--
-- Structure de la table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL COMMENT 'Référence vers products.id',
  `image_path` varchar(255) NOT NULL COMMENT 'Chemin relatif de l''image (ex: "assets/img/image123.jpg")',
  `display_order` int(11) DEFAULT 0 COMMENT 'Ordre d''affichage (0 = premier, 1 = deuxième, etc.)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Date et heure d''ajout de l''image'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des images supplémentaires pour les produits';

--
-- Déchargement des données de la table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `display_order`, `created_at`) VALUES
(2, 10, 'assets/img/69429dab40b39_1765973419.jpg', 0, '2025-12-17 12:10:19'),
(3, 11, 'assets/img/69429f4da949e_1765973837.jpg', 0, '2025-12-17 12:17:17'),
(4, 11, 'assets/img/69429f4daba29_1765973837.jpg', 1, '2025-12-17 12:17:17'),
(5, 12, 'assets/img/6942a04a318c1_1765974090.jpg', 0, '2025-12-17 12:21:30'),
(6, 13, 'assets/img/6942a34d5f040_1765974861.jpg', 0, '2025-12-17 12:34:21'),
(7, 15, 'assets/img/6942a4aa94aa2_1765975210.jpg', 0, '2025-12-17 12:40:10'),
(8, 19, 'assets/img/6942aa71955ff_1765976689.jpg', 0, '2025-12-17 13:04:49');

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'Nom de la prestation',
  `slug` varchar(255) NOT NULL COMMENT 'Identifiant unique pour les URLs',
  `description` text DEFAULT NULL COMMENT 'Description détaillée',
  `price` decimal(10,2) NOT NULL COMMENT 'Prix en euros',
  `duration` int(11) NOT NULL COMMENT 'Durée en minutes',
  `is_active` tinyint(1) DEFAULT 1 COMMENT 'Service actif (1) ou inactif (0)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `description`, `price`, `duration`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Soin cryothérapie + coupe fourche', 'cryotherapie_fourche', 'Un soin complet et revitalisant utilisant la cryothérapie pour renforcer les fibres capillaires.', 90.00, 105, 1, '2025-12-16 16:57:22', NULL),
(2, 'Soin cryothérapie', 'cryotherapie', 'Soin profond par thérapie froide pour redonner brillance et vitalité aux cheveux.', 80.00, 90, 1, '2025-12-16 16:57:22', NULL),
(3, 'Soin Protéiné', 'soin_prot_in_', 'Un soin fortifiant et protéiné pour gainer vos cheveux et les rendre plus fort et épais. Idéale avant un sleekpress.', 80.45, 90, 1, '2025-12-16 17:04:46', '2025-12-17 13:13:30');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

-- (données de démonstration retirées pour la publication)

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `created_at` (`created_at`);

--
-- Index pour la table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Index pour la table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Index pour la table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `display_order` (`display_order`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `is_active` (`is_active`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
