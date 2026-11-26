-- ============================================
-- CRÉATION DE LA TABLE 'services'
-- ============================================
-- Cette table permet de gérer les prestations/services proposés
-- pour les rendez-vous (cryothérapie, coupe, etc.)
-- 
-- Remplace les services codés en dur dans prendre_rdv.php et form_rdv.php
-- ============================================

-- Structure de la table `services`
CREATE TABLE IF NOT EXISTS `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'Nom de la prestation (ex: "Soin cryothérapie + coupe fourche")',
  `slug` varchar(255) NOT NULL COMMENT 'Identifiant unique en minuscules pour les URLs (ex: "cryotherapie_fourche")',
  `description` text DEFAULT NULL COMMENT 'Description détaillée de la prestation',
  `price` decimal(10,2) NOT NULL COMMENT 'Prix de la prestation en euros',
  `duration` int(11) NOT NULL COMMENT 'Durée de la prestation en minutes (ex: 90 pour 1h30)',
  `is_active` tinyint(1) DEFAULT 1 COMMENT 'Indique si le service est actif et disponible à la réservation (1 = actif, 0 = inactif)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Date et heure de création du service',
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp() COMMENT 'Date et heure de dernière modification',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des prestations/services disponibles pour les rendez-vous';

-- ============================================
-- INSERTION DES DONNÉES INITIALES
-- ============================================
-- Insertion des services actuellement codés en dur dans le code
-- Ces données correspondent à celles définies dans admin/services.php

INSERT INTO `services` (`name`, `slug`, `description`, `price`, `duration`, `is_active`) VALUES
('Soin cryothérapie + coupe fourche', 'cryotherapie_fourche', 'Un soin complet et revitalisant utilisant la cryothérapie pour renforcer les fibres capillaires.', 90.00, 105, 1),
('Soin cryothérapie', 'cryotherapie', 'Soin profond par thérapie froide pour redonner brillance et vitalité aux cheveux.', 80.00, 90, 1);

-- ============================================
-- OPTIONNEL : MODIFICATION DE LA TABLE appointments
-- ============================================
-- Si vous souhaitez créer une relation entre appointments et services,
-- vous pouvez ajouter une clé étrangère (FOREIGN KEY)
-- 
-- ATTENTION : Cette modification nécessite que tous les services existants
-- dans appointments.service correspondent à des slugs dans la table services
-- 
-- Décommentez les lignes suivantes si vous voulez activer cette relation :

/*
-- Ajout d'une colonne service_id pour la relation
ALTER TABLE `appointments` 
ADD COLUMN `service_id` int(11) DEFAULT NULL COMMENT 'Référence vers services.id' AFTER `service`,
ADD KEY `service_id` (`service_id`),
ADD CONSTRAINT `appointments_ibfk_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL;

-- Mise à jour des appointments existants pour lier avec les services
UPDATE `appointments` a
INNER JOIN `services` s ON a.service = s.slug
SET a.service_id = s.id;
*/

-- ============================================
-- NOTES IMPORTANTES
-- ============================================
-- 1. Le champ 'slug' est unique et sert d'identifiant pour les URLs
--    (ex: form_rdv.php?service=cryotherapie_fourche)
--
-- 2. Le champ 'duration' est en minutes pour faciliter les calculs
--    (ex: 90 minutes = 1h30, 105 minutes = 1h45)
--
-- 3. Le champ 'is_active' permet de désactiver temporairement un service
--    sans le supprimer de la base de données
--
-- 4. Après avoir créé cette table, vous devrez modifier les fichiers PHP suivants :
--    - admin/services.php : Remplacer le tableau codé en dur par une requête SQL
--    - admin/service_add.php : Implémenter l'ajout de services
--    - admin/service_edit.php : Implémenter la modification de services
--    - form_rdv.php : Récupérer les durées depuis la base de données
--    - prendre_rdv.php : Afficher les services depuis la base de données
--
-- ============================================

