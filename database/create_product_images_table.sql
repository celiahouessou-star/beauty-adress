-- ============================================
-- CRÉATION DE LA TABLE 'product_images'
-- ============================================
-- Cette table permet de stocker plusieurs images pour chaque produit
-- en plus de l'image principale stockée dans products.image
-- ============================================

-- Structure de la table `product_images`
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL COMMENT 'Référence vers products.id',
  `image_path` varchar(255) NOT NULL COMMENT 'Chemin relatif de l\'image (ex: "assets/img/image123.jpg")',
  `display_order` int(11) DEFAULT 0 COMMENT 'Ordre d\'affichage (0 = premier, 1 = deuxième, etc.)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Date et heure d\'ajout de l\'image',
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `display_order` (`display_order`),
  CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des images supplémentaires pour les produits';

-- ============================================
-- NOTES IMPORTANTES
-- ============================================
-- 1. La table products.image reste l'image principale du produit
-- 2. Cette table stocke les images supplémentaires
-- 3. Le champ display_order permet de contrôler l'ordre d'affichage
-- 4. ON DELETE CASCADE : si un produit est supprimé, ses images sont aussi supprimées
--
-- ============================================

