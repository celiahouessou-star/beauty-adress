<?php 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// db
include 'includes/db.php'; 

// Herder
include "includes/header.php"; ?>

<!-- ============================================
     MESSAGE DE DÉCONNEXION
     ============================================ -->
<?php if (isset($_SESSION['logout_message'])): ?>
    <div id="logoutMessage" 
         class="mx-auto mt-4 w-11/12 md:w-1/2 text-center 
                bg-green-100 text-green-800 font-inter py-3 px-4 rounded-lg 
                shadow-lg opacity-0 transition-opacity duration-700 border border-green-300">
        <?= htmlspecialchars($_SESSION['logout_message']) ?>
    </div>
    <script>
        const logoutMsg = document.getElementById("logoutMessage");
        setTimeout(() => { logoutMsg.classList.remove("opacity-0"); }, 100);
        setTimeout(() => { logoutMsg.classList.add("opacity-0"); }, 3000);
        setTimeout(() => { logoutMsg.style.display = "none"; }, 3800);
    </script>
    <?php unset($_SESSION['logout_message']); ?>
<?php endif; ?>

<!-- ============================================
     MESSAGE DE CHANGEMENT DE RÔLE
     ============================================ -->
<?php if (isset($_SESSION['role_changed_message'])): ?>
    <div id="roleChangedMessage" 
         class="mx-auto mt-4 w-11/12 md:w-1/2 text-center 
                bg-blue-100 text-blue-800 font-inter py-3 px-4 rounded-lg 
                shadow-lg opacity-0 transition-opacity duration-700 border border-blue-300">
        <?= htmlspecialchars($_SESSION['role_changed_message']) ?>
    </div>
    <script>
        const roleMsg = document.getElementById("roleChangedMessage");
        setTimeout(() => { roleMsg.classList.remove("opacity-0"); }, 100);
        setTimeout(() => { roleMsg.classList.add("opacity-0"); }, 3000);
        setTimeout(() => { roleMsg.style.display = "none"; }, 3800);
    </script>
    <?php unset($_SESSION['role_changed_message']); ?>
<?php endif; ?>

</br>
<h1 class="font-moragon text-3xl font-bold mb-6 text-pink-500 text-center">Meilleurs Ventes</h1>

<div class=" font-moragon grid grid-cols-1 md:grid-cols-3 gap-6">
<?php
$stmt = $pdo->query("SELECT * FROM products LIMIT 3");

while ($p = $stmt->fetch(PDO::FETCH_ASSOC)):

  $isFav = isset($_SESSION['favorites'][$p['id']]);
?>
  <!-- Carte produit avec effet de zoom au survol -->
  <!-- 
    transition-transform duration-300 : transition fluide pour l'effet de zoom
    hover:scale-105 : zoom in (agrandissement de 5%) quand on survole la carte
    overflow-hidden : empêche le contenu de déborder lors du zoom
  -->
  <div class="bg-white shadow rounded-lg p-4 transition-transform duration-300 hover:scale-105 overflow-hidden">
    <!-- 
      Lien englobant : rend toute la zone (image, titre, description, prix)
      cliquable pour accéder à la page détail du produit.
      Le cursor-pointer indique que la zone est cliquable
    -->
    <a 
      href="produit.php?id=<?= (int)$p['id'] ?>"
      class="block cursor-pointer"
      title="Voir le détail du produit"
    >
      <!-- Image du produit (sans zoom, seul la carte zoom) -->
      <img 
        src="assets/img/<?= htmlspecialchars($p['image']) ?>" 
        class="w-full h-40 object-cover rounded-md" 
        alt="<?= htmlspecialchars($p['name']) ?>"
      >

      <!-- Nom du produit -->
      <h2 class="font-inter text-lg font-semibold mb-2">
        <?= htmlspecialchars($p['name']) ?>
      </h2>

      <!-- Description tronquée (50 premiers caractères) -->
      <p class="font-inter text-gray-600">
        <?= htmlspecialchars(substr($p['description'], 0, 50)) ?>...
      </p>

      <!-- Prix du produit formaté en euros -->
      <p class="font-inter font-bold text-black mt-2">
        <?= number_format((float)$p['price'], 2, ',', ' ') ?> €
      </p>
    </a>

    <!-- Actions : Ajouter au panier et Ajouter aux favoris -->
    <!-- 
      Ces boutons sont en dehors du lien principal pour permettre
      leur utilisation sans rediriger vers la page produit
    -->
    <div class="mt-3 flex items-center justify-between">
      <!-- Bouton "Ajouter au panier" -->
      <a 
        href="add_to_cart.php?id=<?= (int)$p['id'] ?>"
        class="inline-block bg-pink-300 font-inter text-white px-4 py-2 rounded-lg hover:bg-pink-500 transition"
        title="Ajouter au panier"
      >
        Ajouter au panier
      </a>

      <!-- Lien "Ajouter aux favoris" avec icône cœur -->
      <a 
        href="add_favorite.php?id=<?= (int)$p['id'] ?>"
        class="favorite-link text-2xl transition <?= 
          // Couleur différente si le produit est déjà en favoris
          $isFav ? 'text-pink-500' : 'text-gray-400 hover:text-pink-400'
        ?>"
        data-product-id="<?= (int)$p['id'] ?>"
        data-is-favorite="<?= $isFav ? '1' : '0' ?>"
        title="Ajouter aux favoris"
      >
        ❤
      </a>
    </div>
  </div>

<?php endwhile; ?>


</div>

<section class="py-16 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <div class="grid md:grid-cols-3 gap-10 text-center">
      
      <!-- Bloc 1 -->
      <div class="font-moragon">
        <div class="flex justify-center mb-4">
          <div class="bg-pink-100 rounded-full p-5">
            <!-- Icône check -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
          </div>
        </div>
        <h3 class="text-xl font-bold mb-2">Ingrédients Naturels</h3>
        <p class="font-inter text-gray-600">Formules enrichies en huiles et extraits naturels pour des résultats visibles.</p>
      </div>

      <!-- Bloc 2 -->
      <div class="font-moragon">
        <div class="flex justify-center mb-4">
          <div class="bg-pink-100 rounded-full p-5">
            <!-- Icône livraison -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h13v13H3zM16 8h5l-3 5h-2zM5 18h2a2 2 0 104 0h4a2 2 0 104 0" />
            </svg>
          </div>
        </div>
        <h3 class="text-xl font-bold mb-2">Livraison Rapide</h3>
        <p class="font-inter text-gray-600">Recevez vos produits en 48h partout en France métropolitaine.</p>
      </div>

      <!-- Bloc 3 -->
      <div class="font-moragon">
        <div class="flex justify-center mb-4">
          <div class="bg-pink-100 rounded-full p-5">
            <!-- Icône cœur -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 21.364l-7.682-7.682a4.5 4.5 0 010-6.364z" />
            </svg>
          </div>
        </div>
        <h3 class="text-xl font-bold mb-2">Satisfaction Garantie</h3>
        <p class="font-inter text-gray-600">30 jours pour essayer nos produits et être totalement satisfait.</p>
      </div>

    </div>
  </div>
</section>

<!-- SECTION FAQ -->
<section id="faq" class="max-w-4xl mx-auto py-16 px-6">
  <h2 class="text-3xl text-pink-500 font-bold font-moragon text-center mb-10">
    Foire aux Questions (FAQ)
  </h2>

  <div class="space-y-4">

    <!-- Question 1 -->
    <details class="border border-gray-200 rounded-xl p-4 group">
      <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
        A quels types de cheveux vos produits conviennent-ils ?
        <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
      </summary>
      <p class="font-inter mt-3 text-gray-600">
        Nos produits conviennent aux cheveux bouclés, frisés et crépus. Ils hydratent et nourrissent en profondeur.
      </p>
    </details>

    <!-- Question 2 -->
    <details class="border border-gray-200 rounded-xl p-4 group">
      <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
        En combien de temps ma commande est-elle livrée ?
        <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
      </summary>
      <p class="font-inter mt-3 text-gray-600">
        Les commandes sont livrées en 48h à 72h en France métropolitaine.
      </p>
    </details>

    <!-- Question 3 -->
    <details class="border border-gray-200 rounded-xl p-4 group">
      <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
        Vos produits sont-ils naturels ?
        <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
      </summary>
      <p class="font-inter mt-3 text-gray-600">
        Ils sont composés à plus de 95% d’ingrédients naturels, sans parabènes ni silicones.
      </p>
    </details>

    <!-- Question 4 -->
    <details class="border border-gray-200 rounded-xl p-4 group">
      <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
        Puis-je retourner un produit ?
        <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
      </summary>
      <p class="font-inter mt-3 text-gray-600">
        Oui, tout produit non ouvert peut être renvoyé sous 30 jours.
      </p>
    </details>

    <!-- Question 5 -->
    <details class="border border-gray-200 rounded-xl p-4 group">
      <summary class="flex justify-between items-center cursor-pointer font-semibold text-lg">
        Comment vous contacter ?
        <span class="text-pink-400 group-open:rotate-180 transition-transform">▼</span>
      </summary>
      <p class="font-inter mt-3 text-gray-600">
        Via notre formulaire de contact ou sur Instagram. Réponse sous 24h.
      </p>
    </details>

  </div>
</section>

<!-- Témoignages -->
<section class="py-16 bg-gray-50">
  <div class="max-w-4xl mx-auto">
    <h2 class="text-2xl text-pink-500 font-bold text-center mb-10">Vos Avis</h2>
    <div class="grid md:grid-cols-2 gap-8">
      <blockquote class="font-inter border-l-4 border-black pl-4">
        <p>“Des produits incroyables ! Mes cheveux n’ont jamais été aussi beaux.”</p>
        <footer class="text-sm text-pink-500 mt-2">— Marie</footer>
      </blockquote>
      <blockquote class="font-inter border-l-4 border-black pl-4">
        <p>“Un service impeccable et une qualité au top.”</p>
        <footer class="text-sm text-pink-500 mt-2">— Aïssatou</footer>
      </blockquote>
    </div>
  </div>
</section>





<?php include "includes/footer.php"; ?>
