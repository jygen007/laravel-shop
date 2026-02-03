<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
        <!-- Hero Section -->
        <div class="relative py-12 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="dashboard-hero">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div>
                            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                                Mes Favoris ❤️
                            </h1>
                            <p class="text-gray-300">Vos produits sauvegardés</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <div class="flex items-center space-x-3 bg-gray-800 rounded-2xl px-6 py-3">
                                <div class="w-12 h-12 bg-violet-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-white font-semibold">{{ Auth::user()->name }}</p>
                                    <p class="text-gray-400 text-sm">Membre depuis {{ Auth::user()->created_at->format('m/Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Sidebar Navigation -->
                <div class="lg:col-span-1 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="sidebar">
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl sticky top-6">
                        <!-- Profil Utilisateur -->
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-violet-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-white text-2xl font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <h2 class="text-xl font-bold text-white">{{ Auth::user()->name }}</h2>
                            <p class="text-gray-400 text-sm">{{ Auth::user()->email }}</p>
                            <p class="text-violet-400 text-sm mt-2">Membre Premium</p>
                        </div>

                        <!-- Menu Navigation -->
                        <nav class="space-y-2">
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span>Vue d'Ensemble</span>
                            </a>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Mon Profil</span>
                            </a>

                            <a href="{{ route('dashboard.commandes') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>Mes Commandes</span>
                            </a>

                            <a href="{{ route('dashboard.favoris') }}"
                               class="flex items-center space-x-3 p-3 text-white bg-violet-600 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                <span>Mes Favoris</span>
                            </a>

                            <a href="{{ route('dashboard.securite') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span>Sécurité</span>
                            </a>

                            <a href="{{ route('dashboard.support') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Support</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3 space-y-8">
                    <!-- Header Favoris -->
                    <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="favoris-header">
                        <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                                <div>
                                    <h2 class="text-2xl font-bold text-white mb-2">
                                        {{ count($favoris) }} Produit(s) Favori(s)
                                    </h2>
                                    <p class="text-gray-400">Vos produits sauvegardés pour plus tard</p>
                                </div>
                                <div class="mt-4 md:mt-0 flex space-x-3">
                                    <button class="bg-violet-600 hover:bg-violet-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105">
                                        Tout ajouter au panier
                                    </button>
                                    <button class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300">
                                        Trier par
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Liste des Favoris -->
                    <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="favoris-list">
                        <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl">
                            @if(count($favoris) > 0)
                                <div class="grid gap-6">
                                    @foreach($favoris as $produit)
                                    <div class="bg-gray-750 rounded-2xl p-6 hover:bg-gray-700 transition-all duration-300 transform hover:-translate-y-1">
                                        <div class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0">
                                            <!-- Image du produit -->
                                            <div class="w-24 h-24 bg-gray-600 rounded-xl overflow-hidden flex-shrink-0">
                                                @if($produit['image'])
                                                    <img src="{{ asset('storage/' . $produit['image']) }}" alt="{{ $produit['nom'] }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full bg-gray-600 flex items-center justify-center">
                                                        <span class="text-gray-400 text-sm">IMG</span>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Informations produit -->
                                            <div class="flex-1 md:ml-6 min-w-0">
                                                <div class="flex flex-col md:flex-row md:items-center justify-between">
                                                    <div class="flex-1">
                                                        <h3 class="text-white font-bold text-lg mb-1">{{ $produit['nom'] }}</h3>
                                                        <p class="text-gray-400 text-sm mb-2">{{ $produit['marque'] }} • {{ $produit['categorie'] }}</p>
                                                        <div class="flex items-center space-x-4">
                                                            <span class="text-violet-400 font-bold text-xl">{{ number_format($produit['prix'], 0, ',', ' ') }} Ar</span>
                                                            @if($produit['ancien_prix'])
                                                                <span class="text-gray-500 line-through text-sm">{{ number_format($produit['ancien_prix'], 0, ',', ' ') }} Ar</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <!-- Statut stock -->
                                                    <div class="mt-4 md:mt-0">
                                                        @if($produit['statut_stock'] == 'en_stock')
                                                            <span class="px-3 py-1 bg-green-500/20 text-green-400 text-sm rounded-full">En stock</span>
                                                        @else
                                                            <span class="px-3 py-1 bg-red-500/20 text-red-400 text-sm rounded-full">Rupture de stock</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- Actions -->
                                                <div class="flex items-center justify-between mt-4">
                                                    <span class="text-gray-400 text-sm">Ajouté le {{ $produit['date_ajout'] }}</span>
                                                    <div class="flex items-center space-x-3">
                                                        <button class="bg-violet-600 hover:bg-violet-700 text-white px-6 py-2 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                                                            Ajouter au panier
                                                        </button>
                                                        <button class="text-gray-400 hover:text-red-400 p-2 rounded-lg transition-all duration-300">
                                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <svg class="w-24 h-24 text-gray-600 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    <h3 class="text-2xl font-bold text-gray-400 mb-4">Aucun produit favori</h3>
                                    <p class="text-gray-500 mb-8">Commencez à ajouter des produits à vos favoris pour les retrouver facilement.</p>
                                    <a href="{{ route('produit') }}" class="bg-violet-600 hover:bg-violet-700 text-white px-8 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 inline-block">
                                        Découvrir la boutique
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour les animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = [
                'dashboard-hero',
                'sidebar',
                'favoris-header',
                'favoris-list'
            ];

            sections.forEach((sectionId, index) => {
                setTimeout(() => {
                    const element = document.getElementById(sectionId);
                    if (element) {
                        element.classList.remove('opacity-0', 'translate-y-6');
                        element.classList.add('opacity-100', 'translate-y-0');
                    }
                }, 300 + (index * 150));
            });
        });
    </script>
</x-app-layout>
