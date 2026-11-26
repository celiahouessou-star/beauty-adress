# Structure de la Base de Données ecommerce_db - Documentation Commentée

## Vue d'ensemble
Cette base de données gère un site e-commerce de produits capillaires avec système de rendez-vous.
Elle utilise MySQL/MariaDB avec le moteur InnoDB et l'encodage utf8mb4.

---

## Table 1: `users` - Gestion des utilisateurs

### Description
Stocke les informations des utilisateurs (clients et administrateurs) du site.

### Champs
- **`id`** (int, PRIMARY KEY, AUTO_INCREMENT)
  - Identifiant unique de l'utilisateur
  - S'incrémente automatiquement

- **`name`** (varchar(100), NOT NULL)
  - Nom complet de l'utilisateur
  - Obligatoire

- **`email`** (varchar(150), NOT NULL, UNIQUE)
  - Adresse email de l'utilisateur
  - Utilisé pour la connexion
  - Unique : un email ne peut être utilisé qu'une seule fois

- **`password`** (varchar(255), NOT NULL)
  - Mot de passe hashé (probablement avec bcrypt/argon2)
  - Format : $2y$10$... (indique l'utilisation de bcrypt)

- **`role`** (enum('user','admin'), DEFAULT 'user')
  - Rôle de l'utilisateur dans l'application
  - 'user' : client standard (par défaut)
  - 'admin' : administrateur avec droits étendus

- **`created_at`** (timestamp, DEFAULT current_timestamp())
  - Date et heure de création du compte
  - Rempli automatiquement à la création

### Données existantes
- 1 utilisateur : Célia Houessou (ID: 5, rôle: user)

---

## Table 2: `categories` - Catégories de produits

### Description
Organise les produits en catégories pour faciliter la navigation et le filtrage.

### Champs
- **`id`** (int, PRIMARY KEY, AUTO_INCREMENT)
  - Identifiant unique de la catégorie

- **`name`** (varchar(100), NOT NULL)
  - Nom de la catégorie
  - Exemple : "Shampoings & Soins lavants"

- **`description`** (text, NULL)
  - Description de la catégorie
  - Optionnel, peut être NULL

### Données existantes
5 catégories :
1. Shampoings & Soins lavants
2. Après-shampoings & Masques
3. Produits coiffants
4. Accessoires
5. Huile, Beurre et Serum

### Note
Les IDs ne sont pas séquentiels (1, 2, 5, 6, 8) - certaines catégories ont été supprimées.

---

## Table 3: `products` - Catalogue de produits

### Description
Contient tous les produits disponibles à la vente sur le site.

### Champs
- **`id`** (int, PRIMARY KEY, AUTO_INCREMENT)
  - Identifiant unique du produit

- **`category_id`** (int(11), NULL, FOREIGN KEY → categories.id)
  - Référence à la catégorie du produit
  - Peut être NULL (produit sans catégorie)
  - Si la catégorie est supprimée, cette valeur devient NULL (ON DELETE SET NULL)

- **`name`** (varchar(150), NOT NULL)
  - Nom du produit
  - Exemple : "Shampoing clarifiant"

- **`description`** (text, NULL)
  - Description détaillée du produit
  - Peut contenir plusieurs lignes

- **`price`** (decimal(10,2), NOT NULL)
  - Prix du produit en euros
  - Format : 10 chiffres au total, 2 décimales
  - Exemple : 55.00, 7.90

- **`stock`** (int(11), DEFAULT 0)
  - Quantité disponible en stock
  - Par défaut : 0 (rupture de stock)

- **`image`** (varchar(255), NULL)
  - Nom du fichier image du produit
  - Stocké dans le dossier assets/img/
  - Exemple : "shampoing clarifiant.jpg"

- **`created_at`** (timestamp, DEFAULT current_timestamp())
  - Date et heure d'ajout du produit

### Données existantes
5 produits :
1. Shampoing clarifiant (55€, stock: 30)
2. Masque de protection (60€, stock: 25)
3. Sérum revitalisant (65€, stock: 20)
4. Spray de finition (40€, stock: 30)
5. Bonnet en satin (7.90€, stock: 50)

### Relation
- **FOREIGN KEY** : `category_id` → `categories.id`
  - Si une catégorie est supprimée, les produits gardent leur category_id mais il devient NULL

---

## Table 4: `orders` - Commandes

### Description
Enregistre les commandes passées par les utilisateurs.

### Champs
- **`id`** (int, PRIMARY KEY, AUTO_INCREMENT)
  - Identifiant unique de la commande

- **`user_id`** (int(11), NOT NULL, FOREIGN KEY → users.id)
  - Référence à l'utilisateur qui a passé la commande
  - Obligatoire : une commande doit être associée à un utilisateur
  - Si l'utilisateur est supprimé, la commande est supprimée (ON DELETE CASCADE)

- **`total_price`** (decimal(10,2), NOT NULL)
  - Prix total de la commande en euros
  - Somme de tous les produits + éventuels frais

- **`status`** (enum('en attente','payée','expédiée','livrée'), DEFAULT 'en attente')
  - Statut de la commande
  - 'en attente' : commande créée mais non payée (par défaut)
  - 'payée' : paiement effectué
  - 'expédiée' : commande envoyée
  - 'livrée' : commande reçue par le client

- **`created_at`** (timestamp, DEFAULT current_timestamp())
  - Date et heure de création de la commande

### Relation
- **FOREIGN KEY** : `user_id` → `users.id`
  - Si un utilisateur est supprimé, toutes ses commandes sont supprimées (CASCADE)

### Données existantes
Aucune commande pour le moment.

---

## Table 5: `order_items` - Détails des commandes

### Description
Stocke les produits individuels de chaque commande (ligne de commande).

### Champs
- **`id`** (int, PRIMARY KEY, AUTO_INCREMENT)
  - Identifiant unique de la ligne de commande

- **`order_id`** (int(11), NOT NULL, FOREIGN KEY → orders.id)
  - Référence à la commande parente
  - Si la commande est supprimée, tous ses items sont supprimés (ON DELETE CASCADE)

- **`product_id`** (int(11), NOT NULL, FOREIGN KEY → products.id)
  - Référence au produit commandé
  - Si le produit est supprimé, la ligne de commande est supprimée (ON DELETE CASCADE)

- **`quantity`** (int(11), NOT NULL)
  - Quantité de ce produit dans la commande
  - Exemple : 2 shampoings

- **`price`** (decimal(10,2), NOT NULL)
  - Prix unitaire du produit au moment de la commande
  - Important : ce prix est "figé" même si le prix du produit change ensuite

### Relations
- **FOREIGN KEY** : `order_id` → `orders.id` (CASCADE)
- **FOREIGN KEY** : `product_id` → `products.id` (CASCADE)

### Exemple d'utilisation
Une commande peut contenir plusieurs produits :
- Commande #1 :
  - 2x Shampoing clarifiant (55€ chacun)
  - 1x Masque de protection (60€)
  - Total : 170€

### Données existantes
Aucun item de commande pour le moment.

---

## Table 6: `appointments` - Rendez-vous

### Description
Gère les rendez-vous pour les services (cryothérapie, etc.).

### Champs
- **`id`** (int, PRIMARY KEY, AUTO_INCREMENT)
  - Identifiant unique du rendez-vous

- **`service`** (varchar(255), NOT NULL)
  - Type de service demandé
  - Exemples : 'cryotherapie', 'cryotherapie_fourche'

- **`client_name`** (varchar(255), NOT NULL)
  - Nom du client qui prend le rendez-vous
  - Peut être différent d'un utilisateur enregistré

- **`email`** (varchar(255), NOT NULL)
  - Email du client
  - Utilisé pour la confirmation

- **`phone`** (varchar(20), NOT NULL)
  - Numéro de téléphone du client
  - Format libre (peut contenir des espaces, tirets, etc.)

- **`appointment_date`** (date, NOT NULL)
  - Date du rendez-vous
  - Format : YYYY-MM-DD
  - Exemple : '2025-11-24'

- **`appointment_time`** (time, NOT NULL)
  - Heure du rendez-vous
  - Format : HH:MM:SS
  - Exemple : '10:00:00'

- **`created_at`** (timestamp, DEFAULT current_timestamp())
  - Date et heure de création de la réservation

### Données existantes
3 rendez-vous pour Célia Houessou :
- 2 rendez-vous de cryothérapie fourche
- 1 rendez-vous de cryothérapie

### Note
Cette table n'est pas liée à la table `users` - les rendez-vous peuvent être pris sans compte utilisateur.

---

## Table 7: `newsletter` - Inscriptions à la newsletter

### Description
Stocke les emails des personnes inscrites à la newsletter.

### Champs
- **`id`** (int, PRIMARY KEY, AUTO_INCREMENT)
  - Identifiant unique de l'inscription

- **`email`** (varchar(150), NOT NULL, UNIQUE)
  - Adresse email de l'abonné
  - Unique : un email ne peut s'inscrire qu'une seule fois
  - Empêche les doublons

- **`created_at`** (timestamp, DEFAULT current_timestamp())
  - Date et heure d'inscription

### Données existantes
Aucune inscription pour le moment.

---

## Relations entre les tables (Schéma)

```
users (1) ────────< (N) orders
                           │
                           │ (1)
                           │
                           └───< (N) order_items
                                        │
                                        │ (N)
                                        │
products (1) ──────────────────────────┘

categories (1) ────< (N) products

appointments (table indépendante)
newsletter (table indépendante)
```

### Explications des relations

1. **users → orders** (1 à N)
   - Un utilisateur peut avoir plusieurs commandes
   - Une commande appartient à un seul utilisateur
   - Suppression en cascade : si l'utilisateur est supprimé, ses commandes le sont aussi

2. **orders → order_items** (1 à N)
   - Une commande contient plusieurs lignes (produits)
   - Une ligne appartient à une seule commande
   - Suppression en cascade : si la commande est supprimée, ses lignes le sont aussi

3. **products → order_items** (1 à N)
   - Un produit peut apparaître dans plusieurs commandes
   - Une ligne de commande référence un seul produit
   - Suppression en cascade : si le produit est supprimé, les lignes de commande le sont aussi

4. **categories → products** (1 à N)
   - Une catégorie peut contenir plusieurs produits
   - Un produit appartient à une catégorie (ou aucune si NULL)
   - Suppression en cascade partielle : si la catégorie est supprimée, les produits gardent leur category_id mais il devient NULL

---

## Index et performances

### Index primaires (PRIMARY KEY)
Toutes les tables ont un index primaire sur `id` pour accélérer les recherches par identifiant.

### Index uniques (UNIQUE)
- `users.email` : garantit l'unicité des emails
- `newsletter.email` : garantit l'unicité des emails dans la newsletter

### Index de clés étrangères (FOREIGN KEY)
- `orders.user_id` : accélère les jointures avec users
- `order_items.order_id` : accélère les recherches de produits d'une commande
- `order_items.product_id` : accélère les jointures avec products
- `products.category_id` : accélère les filtrages par catégorie

---

## Contraintes d'intégrité

### Contraintes de clés étrangères (FOREIGN KEY)

1. **orders.user_id → users.id**
   - `ON DELETE CASCADE` : si un utilisateur est supprimé, toutes ses commandes sont supprimées
   - Empêche de créer une commande sans utilisateur valide

2. **order_items.order_id → orders.id**
   - `ON DELETE CASCADE` : si une commande est supprimée, tous ses items sont supprimés
   - Empêche de créer un item sans commande valide

3. **order_items.product_id → products.id**
   - `ON DELETE CASCADE` : si un produit est supprimé, toutes les lignes de commande le référençant sont supprimées
   - Empêche de créer un item sans produit valide

4. **products.category_id → categories.id**
   - `ON DELETE SET NULL` : si une catégorie est supprimée, les produits gardent leur category_id mais il devient NULL
   - Permet de garder les produits même si leur catégorie est supprimée

---

## Points d'attention et améliorations possibles

### 1. Sécurité
- Les mots de passe sont hashés (bonne pratique)
- Pas de table de sessions : les sessions PHP sont gérées côté serveur

### 2. Gestion des stocks
- Le stock est géré dans `products.stock`
- Aucune vérification automatique lors de la commande (à implémenter dans le code PHP)

### 3. Historique des prix
- Les prix dans `order_items.price` permettent de garder l'historique
- Si le prix d'un produit change, les anciennes commandes gardent l'ancien prix

### 4. Rendez-vous
- Pas de validation des créneaux disponibles
- Pas de système de confirmation/annulation
- Pas de lien avec les utilisateurs (peut être voulu pour permettre les RDV sans compte)

### 5. Newsletter
- Pas de système de désinscription
- Pas de champ pour gérer les préférences d'envoi

### 6. Commandes
- Pas de gestion des adresses de livraison
- Pas de gestion des modes de paiement dans la base
- Pas de suivi de livraison (numéro de suivi)

---

## Requêtes SQL utiles

### Récupérer tous les produits avec leur catégorie
```sql
SELECT p.*, c.name as category_name
FROM products p
LEFT JOIN categories c ON p.category_id = c.id;
```

### Récupérer une commande avec ses produits
```sql
SELECT o.*, oi.quantity, oi.price, p.name as product_name
FROM orders o
JOIN order_items oi ON o.id = oi.order_id
JOIN products p ON oi.product_id = p.id
WHERE o.id = 1;
```

### Compter les produits par catégorie
```sql
SELECT c.name, COUNT(p.id) as nb_products
FROM categories c
LEFT JOIN products p ON c.id = p.category_id
GROUP BY c.id, c.name;
```

---

## Conclusion

Cette base de données est bien structurée pour un site e-commerce basique avec :
- ✅ Gestion des utilisateurs et authentification
- ✅ Catalogue de produits avec catégories
- ✅ Système de commandes complet
- ✅ Prise de rendez-vous
- ✅ Newsletter

Les relations sont correctement définies avec des contraintes d'intégrité appropriées.

