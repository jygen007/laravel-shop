<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-8 opacity-0 transform translate-y-4 transition-all duration-700 ease-out" id="breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <a href="{{ route('accueil') }}"
                            class="text-violet-400 hover:text-violet-300 transition-colors duration-300">
                            Accueil
                        </a>
                    </li>
                    <li class="text-gray-500">/</li>
                    <li class="text-gray-300">Tableau de bord</li>
                </ol>
            </nav>

            <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="dashboard-content">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                        Bonjour, {{ Auth::user()->name }} 👋
                    </h1>
                    <p class="text-gray-400">Gérez vos commandes et suivez vos achats</p>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div
                        class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Commandes totales</p>
                                <p class="text-2xl font-bold text-white">{{ $stats['total_commandes'] }}</p>
                            </div>
                            <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">En attente</p>
                                <p class="text-2xl font-bold text-white">{{ $stats['commandes_attente'] }}</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Livrées</p>
                                <p class="text-2xl font-bold text-white">{{ $stats['commandes_livrees'] }}</p>
                            </div>
                            <div class="w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-400 text-sm mb-1">Total dépensé</p>
                                <p class="text-2xl font-bold text-white">
                                    {{ number_format($stats['total_depense'], 0, ',', ' ') }} Ar</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commandes Section -->
                <div class="bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-700">
                        <h2 class="text-xl font-bold text-white flex items-center space-x-2">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span>Mes commandes</span>
                        </h2>
                    </div>

                    <div class="p-6">
                        @if ($commandes->count() > 0)
                            <div class="space-y-4">
                                @foreach ($commandes as $commande)
                                    <div
                                        class="bg-gray-750 rounded-xl p-6 hover:shadow-lg transition-all duration-300 border border-gray-700">
                                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-4 mb-3">
                                                    <h3 class="text-lg font-semibold text-white">
                                                        Commande #{{ $commande->id }}
                                                    </h3>
                                                    <span
                                                        class="px-3 py-1 rounded-full text-xs font-medium
                                                @if ($commande->status == 'livree') bg-green-500/20 text-green-400
                                                @elseif($commande->status == 'expediee') bg-blue-500/20 text-blue-400
                                                @elseif($commande->status == 'confirmee') bg-violet-500/20 text-violet-400
                                                @elseif($commande->status == 'en_attente') bg-yellow-500/20 text-yellow-400
                                                @else bg-red-500/20 text-red-400 @endif">
                                                        {{ $commande->statut_formate }}
                                                    </span>
                                                </div>

                                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                                    <div>
                                                        <p class="text-gray-400">Date</p>
                                                        <p class="text-white">{{ $commande->date_formatee }}</p>
                                                    </div>
                                                    <div>
                                                        <p class="text-gray-400">Total</p>
                                                        <p class="text-white font-semibold">
                                                            {{ number_format($commande->total, 0, ',', ' ') }} Ar</p>
                                                    </div>
                                                    <div>
                                                        <p class="text-gray-400">Articles</p>
                                                        <p class="text-white">{{ $commande->produits->count() }}
                                                            produit(s)</p>
                                                    </div>
                                                </div>

                                                <!-- Produits de la commande -->
                                                <div class="mt-4">
                                                    <p class="text-gray-400 text-sm mb-2">Produits :</p>
                                                    <div class="flex flex-wrap gap-2">
                                                        @foreach ($commande->produits as $produit)
                                                            <span
                                                                class="bg-gray-700 px-3 py-1 rounded-lg text-sm text-gray-300">
                                                                {{ $produit->nom }} (x{{ $produit->pivot->quantite }})
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex space-x-3 mt-4 lg:mt-0 lg:ml-6">
                                                <a href="{{ route('commande.show', $commande->id) }}"
                                                    class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 flex items-center space-x-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>Détails</span>
                                                </a>

                                                @if ($commande->status == 'en_attente')
                                                    <form action="{{ route('commande.annuler', $commande->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 flex items-center space-x-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                            <span>Annuler</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div
                                    class="w-24 h-24 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-4">Aucune commande</h3>
                                <p class="text-gray-400 mb-8">Vous n'avez pas encore passé de commande.</p>
                                <a href="{{ route('produit') }}"
                                    class="bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold py-3 px-8 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20">
                                    Découvrir nos produits
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <a href="{{ route('produit') }}"
                        class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-1 text-center group">
                        <div
                            class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Continuer mes achats</h3>
                        <p class="text-gray-400 text-sm">Découvrir de nouveaux produits</p>
                    </a>

                    <a href="{{ route('panier.index') }}"
                        class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-1 text-center group">
                        <div
                            class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Voir mon panier</h3>
                        <p class="text-gray-400 text-sm">Gérer mes articles</p>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-1 text-center group">
                        <div
                            class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-white mb-2">Mon profil</h3>
                        <p class="text-gray-400 text-sm">Modifier mes informations</p>
                    </a>
                </div>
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
                document.getElementById('dashboard-content').classList.remove('opacity-0', 'translate-y-6');
                document.getElementById('dashboard-content').classList.add('opacity-100', 'translate-y-0');
            }, 400);

            // Gestion des messages flash
            @if (session('success'))
                showNotification('{{ session('success') }}', 'success');
            @endif

            @if (session('error'))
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
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
    </style>
</x-app-layout>
