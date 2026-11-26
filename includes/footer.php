</main>

<footer class="bg-gray-900 text-white p-8 mt-20">
  <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-8 text-center md:text-left">

    <!-- Logo et copyright -->
    <div class="font-moragon">
      <a href="index.php">
    <img src="assets/logo.png" alt="Logo" class="w-20px h-20px object-cover">
  </a>
</br>
      <p>© <?= date("Y") ?> - Tous droits réservés</p>
    </div>

    <!-- Réseaux sociaux + Mail -->
    <div>
      <h3 class="font-moragon mb-4">Suivez-nous</h3>
      <div class="flex justify-center md:justify-start space-x-4">
        <a href="https://facebook.com" target="_blank">
          <img src="icons/facebook.png" alt="Facebook" class="w-6 h-6 hover:opacity-75">
        </a>
        <a href="https://instagram.com" target="_blank">
          <img src="icons/instagram.png" alt="Instagram" class="w-6 h-5 hover:opacity-75">
        </a>
        <a href="https://twitter.com" target="_blank">
          <img src="icons/twitter.png" alt="Twitter" class="w-6 h-6 hover:opacity-75">
        </a>
        <a href="mailto:contact@cosmetiqueshop.com">
          <img src="icons/email.png" alt="Email" class="w-6 h-6 hover:opacity-75">
        </a>
      </div>
    </div>

    <!-- Moyens de paiement -->
    <div>
      <br/>
      <div class="flex justify-center md:justify-start space-x-4">
        <img src="payments/visa.png" alt="Visa" class="h-8">
        <img src="payments/mastercard.png" alt="Mastercard" class="h-8">
        <img src="payments/paypal.png" alt="PayPal" class="h-8">
        <img src="payments/amex.png" alt="American Express" class="h-8">
        <img src="payments/cb.jpg" alt="Carte Banquaire" class="h-6">
      </div>
    </div>

  </div>
</footer>

<!-- Script pour gérer l'ajout de favoris en AJAX -->
<script>
(function() {
  // Fonction pour mettre à jour le compteur de favoris dans le header
  function updateFavoritesCount(count) {
    const favoritesLink = document.querySelector('a[href*="favoris.php"]');
    if (!favoritesLink) return;

    let favoritesBadge = favoritesLink.querySelector('.absolute');
    
    if (count > 0) {
      if (!favoritesBadge) {
        // Créer le badge s'il n'existe pas
        favoritesBadge = document.createElement('span');
        favoritesBadge.className = 'absolute -top-2 -right-2 bg-pink-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full';
        favoritesLink.appendChild(favoritesBadge);
      }
      favoritesBadge.textContent = count;
      favoritesLink.classList.add('text-pink-500', 'border-pink-300');
      favoritesLink.classList.remove('text-black', 'border-gray-300');
    } else {
      if (favoritesBadge) {
        favoritesBadge.remove();
      }
      favoritesLink.classList.remove('text-pink-500', 'border-pink-300');
      favoritesLink.classList.add('text-black', 'border-gray-300');
    }
  }

  // Interception des clics sur les liens favoris
  document.addEventListener('click', function(e) {
    const favoriteLink = e.target.closest('.favorite-link');
    if (!favoriteLink) return;

    // Empêcher le comportement par défaut (redirection)
    e.preventDefault();

    // Récupération de l'ID du produit
    const productId = favoriteLink.getAttribute('data-product-id');
    if (!productId) return;

    // Récupération de l'état actuel
    const isFavorite = favoriteLink.getAttribute('data-is-favorite') === '1';

    // Désactiver le lien pendant la requête
    favoriteLink.style.pointerEvents = 'none';
    favoriteLink.style.opacity = '0.5';

    // Requête AJAX
    fetch('add_favorite.php?id=' + productId, {
      method: 'GET',
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      },
      redirect: 'follow'
    })
    .then(response => {
      // Vérifier si la réponse est du JSON
      const contentType = response.headers.get('content-type');
      if (contentType && contentType.includes('application/json')) {
        return response.json();
      }
      // Si ce n'est pas du JSON, c'est probablement une redirection (utilisateur non connecté)
      // Dans ce cas, suivre la redirection normale
      window.location.href = favoriteLink.getAttribute('href');
      return null;
    })
    .then(data => {
      if (data && data.success) {
        // Mise à jour de l'état du lien
        const newIsFavorite = data.isFavorite;
        favoriteLink.setAttribute('data-is-favorite', newIsFavorite ? '1' : '0');

        // Mise à jour de la couleur du cœur
        if (newIsFavorite) {
          favoriteLink.classList.remove('text-gray-400', 'hover:text-pink-400');
          favoriteLink.classList.add('text-pink-500');
        } else {
          favoriteLink.classList.remove('text-pink-500');
          favoriteLink.classList.add('text-gray-400', 'hover:text-pink-400');
        }

        // Mise à jour du compteur de favoris
        updateFavoritesCount(data.favoritesCount);
      }
    })
    .catch(error => {
      console.error('Erreur lors de l\'ajout aux favoris:', error);
      // En cas d'erreur, rediriger vers la page normale
      window.location.href = favoriteLink.getAttribute('href');
    })
    .finally(() => {
      // Réactiver le lien
      favoriteLink.style.pointerEvents = '';
      favoriteLink.style.opacity = '';
    });
  });
})();
</script>

</body>
</html>
