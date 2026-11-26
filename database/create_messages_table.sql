-- ============================================
-- CRÉATION DE LA TABLE 'messages'
-- ============================================
-- Cette table permet de stocker les messages envoyés par les clients
-- via le formulaire de contact
-- ============================================

-- Structure de la table `messages`
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'Nom du client qui envoie le message',
  `email` varchar(255) NOT NULL COMMENT 'Email du client pour la réponse',
  `subject` varchar(255) NOT NULL COMMENT 'Sujet du message',
  `message` text NOT NULL COMMENT 'Contenu du message',
  `is_read` tinyint(1) DEFAULT 0 COMMENT 'Indique si le message a été lu (1 = lu, 0 = non lu)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Date et heure d''envoi du message',
  PRIMARY KEY (`id`),
  KEY `is_read` (`is_read`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Table des messages envoyés par les clients via le formulaire de contact';

-- ============================================
-- NOTES IMPORTANTES
-- ============================================
-- 1. Le champ 'is_read' permet de marquer les messages comme lus/non lus
-- 2. Le champ 'created_at' est automatiquement rempli avec la date/heure d'envoi
-- 3. Après avoir créé cette table, les messages seront automatiquement enregistrés
--    lors de l'envoi du formulaire de contact
--
-- ============================================

