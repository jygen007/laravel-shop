<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-8 opacity-0 transform translate-y-4 transition-all duration-700 ease-out" id="breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <a href="{{ route('accueil') }}" class="text-violet-400 hover:text-violet-300 transition-colors duration-300 flex items-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Accueil</span>
                        </a>
                    </li>
                    <li class="text-gray-500">/</li>
                    <li class="text-gray-300">Panier</li>
                </ol>
            </nav>

            <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="cart-content">
                <div class="flex items-center justify-between mb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-white">Mon Panier</h1>
                    @if(count($panier) > 0)
                    <form action="{{ route('panier.vider') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 flex items-center space-x-2">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>Vider le panier</span>
                        </button>
                    </form>
                    @endif
                </div>

                @if(count($panier) > 0)
                <div class="grid lg:grid-cols-3 gap-8">
                    <!-- Liste des produits -->
                    <div class="lg:col-span-2 space-y-6">
                        @foreach($panier as $item)
                        <div class="bg-gray-800 rounded-2xl p-6 shadow-lg transform transition-all duration-300 hover:shadow-violet-500/10">
                            <div class="flex items-start space-x-4">
                                <!-- Image du produit -->
                                <div class="flex-shrink-0">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['nom'] }}" class="w-20 h-20 object-cover rounded-lg">
                                </div>

                                <!-- Détails du produit -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between">
                                        <div>
                                            <h3 class="text-lg font-semibold text-white mb-1">{{ $item['nom'] }}</h3>
                                            <p class="text-violet-400 text-sm mb-2">{{ $item['marque'] }}</p>
                                            <div class="flex items-center space-x-4 text-sm text-gray-400">
                                                <span>Couleur: {{ $item['couleur'] }}</span>
                                                <span>Taille: {{ $item['taille'] }}</span>
                                            </div>
                                        </div>
                                        <span class="text-xl font-bold text-violet-400">
                                            {{ number_format($item['prix'], 0, ',', ' ') }} Ar
                                        </span>
                                    </div>

                                    <!-- Contrôles de quantité -->
                                    <div class="flex items-center justify-between mt-4">
                                        <div class="flex items-center space-x-3">
                                            <form action="{{ route('panier.mettre-a-jour', $item['id']) }}" method="POST" class="flex items-center space-x-2">
                                                @csrf
                                                <label class="text-gray-400 text-sm">Quantité:</label>
                                                <select name="quantite" onchange="this.form.submit()" class="bg-gray-700 text-white rounded-lg px-3 py-1 border border-gray-600 focus:border-violet-500 focus:outline-none">
                                                    @for($i = 1; $i <= 10; $i++)
                                                        <option value="{{ $i }}" {{ $item['quantite'] == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                    @endfor
                                                </select>
                                            </form>
                                        </div>

                                        <div class="text-lg font-semibold text-white">
                                            Total: {{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} Ar
                                        </div>

                                        <form action="{{ route('panier.supprimer', $item['id']) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition-colors duration-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-gray-800 rounded-2xl p-6 shadow-lg sticky top-6">
                            <h2 class="text-xl font-semibold text-white mb-4 flex items-center space-x-2">
                                <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <span>Récapitulatif</span>
                            </h2>

                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-gray-300">
                                    <span>Sous-total</span>
                                    <span>{{ number_format($total, 0, ',', ' ') }} Ar</span>
                                </div>
                                <div class="flex justify-between text-gray-300">
                                    <span>Livraison</span>
                                    <span class="text-green-400">Gratuite</span>
                                </div>
                                <div class="border-t border-gray-700 pt-3">
                                    <div class="flex justify-between text-lg font-semibold text-white">
                                        <span>Total</span>
                                        <span>{{ number_format($total, 0, ',', ' ') }} Ar</span>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('commande.passer') }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20 flex items-center justify-center space-x-3 group">
                                    <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span class="text-lg">Passer la commande</span>
                                </button>
                            </form>

                            <div class="mt-4 text-center">
                                <a href="{{ route('accueil') }}" class="text-violet-400 hover:text-violet-300 transition-colors duration-300 flex items-center justify-center space-x-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                    </svg>
                                    <span>Continuer mes achats</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- Panier vide -->
                <div class="bg-gray-800 rounded-2xl p-12 text-center shadow-lg">
                    <div class="w-24 h-24 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-4">Votre panier est vide</h2>
                    <p class="text-gray-400 mb-8">Découvrez nos produits et trouvez votre paire parfaite</p>
                    <a href="{{ route('accueil') }}" class="inline-block bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold py-3 px-8 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20">
                        Découvrir les produits
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- JavaScript pour les animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée
            setTimeout(() => {
                document.getElementById('breadcrumb').classList.remove('opacity-0', 'translate-y-4');
                document.getElementById('breadcrumb').classList.add('opacity-100', 'translate-y-0');
            }, 200);

            setTimeout(() => {
                document.getElementById('cart-content').classList.remove('opacity-0', 'translate-y-6');
                document.getElementById('cart-content').classList.add('opacity-100', 'translate-y-0');
            }, 400);

            // Gestion des messages flash
            @if(session('success'))
                showNotification('{{ session('success') }}', 'success');
            @endif

            @if(session('error'))
                showNotification('{{ session('error') }}', 'error');
            @endif
        });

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
        .bg-gradient-to-br {
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
    </style>
</x-app-layout>
