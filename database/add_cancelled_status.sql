-- ============================================
-- AJOUT DU STATUT "annulée" À LA TABLE orders
-- ============================================
-- Ce script ajoute le statut "annulée" à l'enum de la colonne status
-- dans la table orders pour permettre l'annulation de commandes
-- ============================================

-- Modification de l'enum pour inclure "annulée"
ALTER TABLE `orders` 
MODIFY COLUMN `status` ENUM('en attente','payée','expédiée','livrée','annulée') 
DEFAULT 'en attente';

-- ============================================
-- NOTES
-- ============================================
-- Après avoir exécuté ce script, vous pourrez utiliser le statut "annulée"
-- dans l'interface admin pour marquer une commande comme annulée.
--
-- ============================================

