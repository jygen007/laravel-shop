<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-8 opacity-0 transform translate-y-4 transition-all duration-700 ease-out" id="breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <a href="{{ route('accueil') }}" class="text-violet-400 hover:text-violet-300 transition-colors duration-300 flex items-center space-x-1">
                            <!-- Home Icon -->
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Accueil</span>
                        </a>
                    </li>
                    <li class="text-gray-500">/</li>
                    <li>
                        <a href="{{ route('produit') }}" class="text-violet-400 hover:text-violet-300 transition-colors duration-300">
                            Produits
                        </a>
                    </li>
                    <li class="text-gray-500">/</li>
                    <li class="text-gray-300">{{ $produit->nom }}</li>
                </ol>
            </nav>

            <div class="grid lg:grid-cols-2 gap-12 items-start opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="product-content">
                <!-- Image Gallery -->
                <div class="space-y-4">
                    <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-2xl group">
                        <div class="relative overflow-hidden">
                            <img
                                src="{{ asset($produit->image) }}"
                                alt="{{ $produit->nom }}"
                                class="w-full h-96 object-cover transform group-hover:scale-105 transition-transform duration-700 ease-out"
                                id="main-image"
                            >
                            <div class="absolute top-4 right-4">
                                <span class="bg-violet-600 text-white text-sm font-semibold px-3 py-1 rounded-full shadow-lg">
                                    {{ $produit->categorie->nom }}
                                </span>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="space-y-6">
                    <!-- Header -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h1 class="text-4xl font-bold text-white leading-tight">{{ $produit->nom }}</h1>
                            <span class="text-2xl font-bold text-violet-400 bg-violet-500/10 px-4 py-2 rounded-xl">
                                {{ number_format($produit->prix, 0, ',', ' ') }} Ar
                            </span>
                        </div>
                        <p class="text-xl text-violet-300 font-semibold">{{ $produit->marque->nom }} • {{ $produit->modele }}</p>
                    </div>

                    <!-- Specifications -->
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-lg">
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Caractéristiques</span>
                        </h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-violet-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17v4a2 2 0 002 2h4M15 5l4 4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-gray-400 text-sm">Couleur</p>
                                        <p class="text-white font-medium">{{ $produit->couleur }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-violet-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-gray-400 text-sm">Taille</p>
                                        <p class="text-white font-medium">{{ $produit->taille }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-violet-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-gray-400 text-sm">Marque</p>
                                        <p class="text-white font-medium">{{ $produit->marque->nom }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-violet-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-gray-400 text-sm">Catégorie</p>
                                        <p class="text-white font-medium">{{ $produit->categorie->nom }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-lg">
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Description</span>
                        </h2>
                        <p class="text-gray-300 leading-relaxed text-lg">{{ $produit->description }}</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-4">
                        <!-- Add to Cart Form -->
                        <form action="{{ route('panier.ajouter', $produit->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20 flex items-center justify-center space-x-3 group">
                                <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span class="text-lg">Ajouter au panier</span>
                            </button>
                        </form>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Add to Wishlist Form -->
                            <form action="{{ route('favoris.ajouter', $produit->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    <span>Favoris</span>
                                </button>
                            </form>

                            <!-- Share Button -->
                            <button onclick="partagerProduit()" class="w-full bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 transform hover:scale-105 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                </svg>
                                <span>Partager</span>
                            </button>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-lg">
                        <div class="grid grid-cols-3 gap-6 text-center">
                            <div class="space-y-2">
                                <div class="w-12 h-12 bg-violet-600 rounded-full flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <p class="text-white font-semibold">Livraison gratuite</p>
                                <p class="text-gray-400 text-sm">Sous 48h</p>
                            </div>
                            <div class="space-y-2">
                                <div class="w-12 h-12 bg-violet-600 rounded-full flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </div>
                                <p class="text-white font-semibold">Retour facile</p>
                                <p class="text-gray-400 text-sm">30 jours</p>
                            </div>
                            <div class="space-y-2">
                                <div class="w-12 h-12 bg-violet-600 rounded-full flex items-center justify-center mx-auto">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <p class="text-white font-semibold">Paiement sécurisé</p>
                                <p class="text-gray-400 text-sm">Cryptage SSL</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour les fonctionnalités -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée
            setTimeout(() => {
                document.getElementById('breadcrumb').classList.remove('opacity-0', 'translate-y-4');
                document.getElementById('breadcrumb').classList.add('opacity-100', 'translate-y-0');
            }, 200);

            setTimeout(() => {
                document.getElementById('product-content').classList.remove('opacity-0', 'translate-y-6');
                document.getElementById('product-content').classList.add('opacity-100', 'translate-y-0');
            }, 400);

            // Effet de zoom sur l'image principale
            const mainImage = document.getElementById('main-image');
            if (mainImage) {
                mainImage.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                });

                mainImage.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            }

            // Effets sur les boutons
            const buttons = document.querySelectorAll('button');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // Fonction de partage
        function partagerProduit() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ $produit->nom }}',
                    text: 'Découvrez ce produit incroyable : {{ $produit->nom }}',
                    url: window.location.href,
                })
                .then(() => console.log('Partage réussi'))
                .catch((error) => console.log('Erreur de partage', error));
            } else {
                // Fallback pour les navigateurs qui ne supportent pas l'API de partage
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Lien copié dans le presse-papiers !');
                }).catch(() => {
                    // Fallback ultime
                    const tempInput = document.createElement('input');
                    tempInput.value = window.location.href;
                    document.body.appendChild(tempInput);
                    tempInput.select();
                    document.execCommand('copy');
                    document.body.removeChild(tempInput);
                    alert('Lien copié dans le presse-papiers !');
                });
            }
        }

        // Gestion des messages flash (succès/erreur)
        @if(session('success'))
            showNotification('{{ session('success') }}', 'success');
        @endif

        @if(session('error'))
            showNotification('{{ session('error') }}', 'error');
        @endif

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 transform transition-transform duration-300 ${
                type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white'
            }`;
            notification.textContent = message;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }
    </script>

    <style>
        /* Styles additionnels pour améliorer l'apparence */
        .bg-gradient-to-br {
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Effet de brillance sur les cartes */
        .shadow-2xl {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .hover\:shadow-violet-500\/20:hover {
            box-shadow: 0 25px 50px -12px rgba(139, 92, 246, 0.2);
        }
    </style>
</x-app-layout>
