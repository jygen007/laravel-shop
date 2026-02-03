<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
        <!-- Hero Section -->
        <div class="relative py-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="products-hero">
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                        Notre <span class="text-violet-500">Collection</span>
                    </h1>
                    <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                        Découvrez notre sélection exclusive de sneakers authentiques et tendance
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Sidebar Filters -->
                <div class="lg:col-span-1 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="filters-sidebar">
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl sticky top-6">
                        <h2 class="text-xl font-bold text-white mb-6 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span>Filtres</span>
                        </h2>

                        <form method="GET" action="{{ route('produit') }}" class="space-y-6">
                            <!-- Search -->
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Recherche</label>
                                <input type="text" name="search" value="{{ request('search') }}"
                                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300"
                                       placeholder="Rechercher un produit...">
                            </div>

                            <!-- Categories -->
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Catégories</label>
                                <select name="categorie" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300">
                                    <option value="">Toutes les catégories</option>
                                    @foreach($categories as $categorie)
                                        <option value="{{ $categorie->id }}" {{ request('categorie') == $categorie->id ? 'selected' : '' }}>
                                            {{ $categorie->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Marques -->
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Marques</label>
                                <select name="marque" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 text-white focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300">
                                    <option value="">Toutes les marques</option>
                                    @foreach($marques as $marque)
                                        <option value="{{ $marque->id }}" {{ request('marque') == $marque->id ? 'selected' : '' }}>
                                            {{ $marque->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Price Range -->
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Prix</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <input type="number" name="prix_min" value="{{ request('prix_min') }}"
                                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300"
                                           placeholder="Min">
                                    <input type="number" name="prix_max" value="{{ request('prix_max') }}"
                                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300"
                                           placeholder="Max">
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="space-y-3">
                                <button type="submit"
                                        class="w-full bg-violet-600 hover:bg-violet-700 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 transform hover:scale-105">
                                    Appliquer les filtres
                                </button>
                                <a href="{{ route('produit') }}"
                                   class="w-full bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-300 transform hover:scale-105 block text-center">
                                    Réinitialiser
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="lg:col-span-3">
                    <!-- Header avec tri et compteur -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="products-header">
                        <div class="mb-4 sm:mb-0">
                            <h2 class="text-2xl font-bold text-white">
                                {{ $produits->total() }} produit(s) trouvé(s)
                            </h2>
                            @if(request()->anyFilled(['search', 'categorie', 'marque', 'prix_min', 'prix_max']))
                                <p class="text-gray-400 text-sm mt-1">
                                    Filtres actifs
                                    <a href="{{ route('produit') }}" class="text-violet-400 hover:text-violet-300 ml-2">
                                        Tout effacer
                                    </a>
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center space-x-4">
                            <span class="text-gray-300 text-sm">Trier par :</span>
                            <select onchange="window.location.href = this.value"
                                    class="bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300">
                                <option value="{{ route('produit', array_merge(request()->except('sort'), ['sort' => 'nouveautes'])) }}"
                                        {{ request('sort', 'nouveautes') == 'nouveautes' ? 'selected' : '' }}>
                                    Nouveautés
                                </option>
                                <option value="{{ route('produit', array_merge(request()->except('sort'), ['sort' => 'prix_croissant'])) }}"
                                        {{ request('sort') == 'prix_croissant' ? 'selected' : '' }}>
                                    Prix croissant
                                </option>
                                <option value="{{ route('produit', array_merge(request()->except('sort'), ['sort' => 'prix_decroissant'])) }}"
                                        {{ request('sort') == 'prix_decroissant' ? 'selected' : '' }}>
                                    Prix décroissant
                                </option>
                                <option value="{{ route('produit', array_merge(request()->except('sort'), ['sort' => 'nom'])) }}"
                                        {{ request('sort') == 'nom' ? 'selected' : '' }}>
                                    Nom A-Z
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Products Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="products-grid">
                        @forelse($produits as $produit)
                        <div class="product-card opacity-0 transform translate-y-10 transition-all duration-700 ease-out"
                             style="transition-delay: {{ $loop->index % 6 * 100 }}ms">
                            <div class="bg-gray-800 rounded-2xl overflow-hidden shadow-2xl hover:shadow-violet-500/20 transition-all duration-500 ease-out group hover:transform hover:-translate-y-2">
                                <div class="h-48 bg-gradient-to-br from-violet-600 to-purple-800 relative overflow-hidden">
                                    @if($produit->image)
                                        <img src="{{ asset($produit->image) }}" alt="{{ $produit->nom }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                                    @else
                                        <div class="w-full h-full bg-gray-700 flex items-center justify-center">
                                            <span class="text-gray-400">Image non disponible</span>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-500"></div>
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-violet-600 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                            {{ $produit->marque->nom }}
                                        </span>
                                    </div>
                                    <div class="absolute top-4 right-4">
                                        <span class="bg-gray-900/80 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                            {{ $produit->categorie->nom }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-6">
                                    <h3 class="text-lg font-bold text-white mb-2 line-clamp-1">{{ $produit->nom }}</h3>
                                    <p class="text-gray-400 text-sm mb-2">
                                        <span class="text-violet-400">{{ $produit->modele }}</span> - {{ $produit->couleur }}
                                    </p>
                                    <p class="text-gray-400 text-sm mb-2">Taille : {{ $produit->taille }}</p>
                                    <p class="text-gray-400 text-sm mb-4 line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit($produit->description, 80) }}
                                    </p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xl font-bold text-violet-400">
                                            {{ number_format($produit->prix, 0, ',', ' ') }} Ar
                                        </span>
                                        <div class="flex space-x-2">
                                            <form action="{{ route('panier.ajouter', $produit->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                        class="bg-violet-600 hover:bg-violet-700 text-white p-2 rounded-lg transition-all duration-300 transform hover:scale-110"
                                                        title="Ajouter au panier">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                    </svg>
                                                </button>
                                            </form>
                                            <a href="{{ route('produit.show', $produit->id) }}"
                                               class="bg-gray-700 hover:bg-gray-600 text-white p-2 rounded-lg transition-all duration-300 transform hover:scale-110"
                                               title="Voir les détails">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-12">
                            <div class="bg-gray-800 rounded-2xl p-12">
                                <div class="w-24 h-24 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-8V4a1 1 0 00-1-1h-2a1 1 0 00-1 1v1M9 7h6"/>
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-4">Aucun produit trouvé</h3>
                                <p class="text-gray-400 mb-8">
                                    @if(request()->anyFilled(['search', 'categorie', 'marque', 'prix_min', 'prix_max']))
                                        Aucun produit ne correspond à vos critères de recherche.
                                        <a href="{{ route('produit') }}" class="text-violet-400 hover:text-violet-300 block mt-2">
                                            Voir tous les produits
                                        </a>
                                    @else
                                        Aucun produit n'est disponible pour le moment.
                                    @endif
                                </p>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($produits->hasPages())
                    <div class="mt-12 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="products-pagination">
                        <div class="bg-gray-800 rounded-2xl p-6">
                            {{ $produits->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour les animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée séquentielle
            const sections = [
                'products-hero',
                'filters-sidebar',
                'products-header',
                'products-grid',
                'products-pagination'
            ];

            sections.forEach((sectionId, index) => {
                setTimeout(() => {
                    const element = document.getElementById(sectionId);
                    if (element) {
                        element.classList.remove('opacity-0', 'translate-y-6');
                        element.classList.add('opacity-100', 'translate-y-0');
                    }
                }, 300 + (index * 200));
            });

            // Animation des cartes produits
            const productCards = document.querySelectorAll('.product-card');
            productCards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.remove('opacity-0', 'translate-y-10');
                    card.classList.add('opacity-100', 'translate-y-0');
                }, 500 + (index * 100));
            });

            // Effets sur les boutons
            const buttons = document.querySelectorAll('button, a');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>

    <style>
        .bg-gradient-to-br {
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Limiter le texte à une ligne */
        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }

        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        /* Style pour la pagination */
        .pagination {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
        }

        .pagination li {
            margin: 0 4px;
        }

        .pagination li a,
        .pagination li span {
            display: block;
            padding: 8px 16px;
            border-radius: 8px;
            background: #374151;
            color: #D1D5DB;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .pagination li a:hover {
            background: #4B5563;
            transform: translateY(-2px);
        }

        .pagination li.active span {
            background: #7C3AED;
            color: white;
        }

        .pagination li.disabled span {
            background: #1F2937;
            color: #6B7280;
        }
    </style>
</x-app-layout>
