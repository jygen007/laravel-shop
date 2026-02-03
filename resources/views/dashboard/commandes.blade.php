<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- En-tête -->
            <div class="mb-8 opacity-0 transform translate-y-6 transition-all duration-800 ease-out"
                id="commandes-header">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                            Mes <span class="text-violet-500">Commandes</span>
                        </h1>
                        <p class="text-gray-300">Historique complet de vos commandes</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center text-violet-400 hover:text-violet-300 font-semibold">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                            Retour au dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Statistiques Commandes -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 opacity-0 transform translate-y-6 transition-all duration-800 ease-out"
                id="commandes-stats">
                <div class="bg-gray-800 rounded-2xl p-6 text-center">
                    <div class="text-2xl font-bold text-white mb-2">{{ $commandes->total() }}</div>
                    <div class="text-gray-400">Total Commandes</div>
                </div>
                <div class="bg-gray-800 rounded-2xl p-6 text-center">
                    <div class="text-2xl font-bold text-green-400 mb-2">
                        {{ $commandes->where('status', 'livrée')->count() }}
                    </div>
                    <div class="text-gray-400">Livrées</div>
                </div>
                <div class="bg-gray-800 rounded-2xl p-6 text-center">
                    <div class="text-2xl font-bold text-yellow-400 mb-2">
                        {{ $commandes->where('status', 'en_attente')->count() }}
                    </div>
                    <div class="text-gray-400">En attente</div>
                </div>
                <div class="bg-gray-800 rounded-2xl p-6 text-center">
                    <div class="text-2xl font-bold text-violet-400 mb-2">
                        {{ number_format($commandes->sum('total'), 0, ',', ' ') }} Ar
                    </div>
                    <div class="text-gray-400">Total dépensé</div>
                </div>
            </div>

            <!-- Liste des Commandes -->
            <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="commandes-list">
                <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl">
                    @if ($commandes->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-700">
                                        <th class="text-left py-4 px-4 text-gray-400 font-semibold">Commande</th>
                                        <th class="text-left py-4 px-4 text-gray-400 font-semibold">Date</th>
                                        <th class="text-left py-4 px-4 text-gray-400 font-semibold">Produit</th>
                                        <th class="text-left py-4 px-4 text-gray-400 font-semibold">Statut</th>
                                        <th class="text-right py-4 px-4 text-gray-400 font-semibold">Total</th>
                                        <th class="text-right py-4 px-4 text-gray-400 font-semibold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($commandes as $commande)
                                        <tr
                                            class="border-b border-gray-700/50 hover:bg-gray-750 transition-colors duration-300">
                                            <td class="py-4 px-4">
                                                <div class="text-white font-semibold">
                                                    CMD-{{ str_pad($commande->id, 6, '0', STR_PAD_LEFT) }}</div>
                                            </td>
                                            <td class="py-4 px-4">
                                                <div class="text-gray-300">{{ $commande->created_at->format('d/m/Y') }}
                                                </div>
                                                <div class="text-gray-400 text-sm">
                                                    {{ $commande->created_at->format('H:i') }}</div>
                                            </td>
                                            <td class="py-4 px-4">
                                                <div class="flex items-center space-x-3">
                                                    <div
                                                        class="w-12 h-12 bg-gray-700 rounded-lg overflow-hidden flex-shrink-0">
                                                        @if ($commande->produit->image)
                                                            <img src="{{ asset('storage/' . $commande->produit->image) }}"
                                                                alt="{{ $commande->produit->nom }}"
                                                                class="w-full h-full object-cover">
                                                        @else
                                                            <div
                                                                class="w-full h-full bg-gray-600 flex items-center justify-center">
                                                                <span class="text-gray-400 text-xs">IMG</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="text-white font-medium text-sm">
                                                            {{ $commande->produit->nom }}</div>
                                                        <div class="text-gray-400 text-xs">
                                                            {{ $commande->produit->marque->nom ?? 'Marque inconnue' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                            @if ($commande->status == 'livrée') bg-green-500/20 text-green-400
                                            @elseif($commande->status == 'en_attente') bg-yellow-500/20 text-yellow-400
                                            @elseif($commande->status == 'annulee') bg-red-500/20 text-red-400
                                            @elseif($commande->status == 'en_cours') bg-blue-500/20 text-blue-400
                                            @else bg-gray-500/20 text-gray-400 @endif">
                                                    {{ $commande->status }}
                                                </span>
                                            </td>
                                            <td class="py-4 px-4 text-right">
                                                <div class="text-white font-bold">
                                                    {{ number_format($commande->total, 0, ',', ' ') }} Ar</div>
                                                <div class="text-gray-400 text-sm">Qty: {{ $commande->quantite }}</div>
                                            </td>
                                            <td class="py-4 px-4 text-right">
                                                <a href="{{ route('commande.show', $commande->id) }}"
                                                    class="inline-flex items-center text-violet-400 hover:text-violet-300 font-semibold text-sm">
                                                    Détails
                                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $commandes->links() }}
                        </div>
                    @else
                        <!-- Aucune commande -->
                        <div class="text-center py-12">
                            <div
                                class="w-24 h-24 bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-12 h-12 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-white mb-4">Aucune commande</h3>
                            <p class="text-gray-400 mb-8">Vous n'avez pas encore passé de commande.</p>
                            <a href="{{ route('produit') }}"
                                class="inline-flex items-center bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-500 ease-out transform hover:scale-105">
                                Découvrir nos produits
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour les animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = [
                'commandes-header',
                'commandes-stats',
                'commandes-list'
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
        });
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

        /* Style pagination */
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
    </style>
</x-app-layout>
