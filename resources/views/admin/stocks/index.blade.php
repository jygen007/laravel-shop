@extends('admin.layouts.app')

@section('title', 'Gestion des Stocks - SoleBrand Admin')

@section('content')
    <!-- En-tête -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white">Gestion des Stocks</h1>
        <p class="text-gray-400 mt-2">Surveillez et gérez les niveaux de stock de vos produits</p>
    </div>

    <!-- Cartes de statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-gray-700 text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">Total Produits</p>
                    <p class="text-lg font-bold text-white">{{ $stats['total_produits'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-green-900 text-green-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">Avec Stock</p>
                    <p class="text-lg font-bold text-white">{{ $stats['avec_stock'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-yellow-900 text-yellow-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">Sans Stock</p>
                    <p class="text-lg font-bold text-white">{{ $stats['sans_stock'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-orange-900 text-orange-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">Stock Faible</p>
                    <p class="text-lg font-bold text-white">{{ $stats['stock_faible'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-red-900 text-red-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">Épuisés</p>
                    <p class="text-lg font-bold text-white">{{ $stats['stock_epuise'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bouton d'ajout -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold text-white">Stocks existants</h2>
        <a href="{{ route('admin.stocks.create') }}"
            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-semibold transition duration-300 text-sm">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Ajouter un stock
        </a>
    </div>

    <!-- Messages -->
    @if (session('success'))
        <div class="bg-green-900 border-l-4 border-green-500 text-green-200 p-4 rounded mb-6 flex items-center">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                    clip-rule="evenodd" />
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tableau des stocks -->
    <div class="bg-gray-800 rounded-lg shadow-md overflow-hidden mb-8">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Produit
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Marque & Catégorie
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Quantité
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Statut
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Dernière mise à jour
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse($stocks as $stock)
                        <tr class="hover:bg-gray-750 transition duration-300">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <img class="h-10 w-10 rounded-lg object-cover border border-gray-200"
                                            src="{{ $stock->produit->image ? asset($stock->produit->image) : asset('images/default-product.jpg') }}" alt="{{ $stock->produit->nom }}">
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-white">
                                            {{ $stock->produit->nom }}
                                        </div>
                                        <div class="text-sm text-gray-400">
                                            {{ $stock->produit->modele }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-white">{{ $stock->produit->marque->nom }}</div>
                                <div class="text-sm text-gray-400">{{ $stock->produit->categorie->nom }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-lg font-semibold text-white">
                                    {{ $stock->quantite }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'epuise' => 'bg-red-900 text-red-200',
                                        'faible' => 'bg-yellow-900 text-yellow-200',
                                        'bon' => 'bg-green-900 text-green-200',
                                    ];
                                    $statusLabels = [
                                        'epuise' => 'Épuisé',
                                        'faible' => 'Stock faible',
                                        'bon' => 'En stock',
                                    ];
                                @endphp
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$stock->niveau_stock] }}">
                                    {{ $statusLabels[$stock->niveau_stock] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                {{ $stock->updated_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('admin.stocks.edit', $stock) }}"
                                        class="flex items-center text-blue-400 hover:text-blue-300 transition duration-300"
                                        title="Modifier">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span class="hidden lg:inline">Modifier</span>
                                    </a>

                                    <form action="{{ route('admin.stocks.destroy', $stock) }}" method="POST"
                                        class="inline"
                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce stock ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="flex items-center text-red-400 hover:text-red-300 transition duration-300">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span class="hidden lg:inline">Supprimer</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center py-8">
                                    <svg class="w-12 h-12 text-gray-600 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                    <p class="text-lg text-white">Aucune stock trouvé</p>
                                    <p class="text-gray-400 mt-2">Commencez par créer un stock pour vos produits</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination Safe -->
    @if (method_exists($stocks, 'links') && $stocks->hasPages())
        <div class="mt-6">
            {{ $stocks->links() }}
        </div>
    @endif

    <!-- Section produits sans stock -->
    @if ($produitsSansStock->count() > 0)
        <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700">
            <div class="px-6 py-4 border-b border-gray-700">
                <h2 class="text-xl font-semibold text-white">Produits sans stock ({{ $produitsSansStock->count() }})</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($produitsSansStock as $produit)
                        <div class="flex items-center justify-between p-4 border border-gray-600 rounded-lg bg-gray-750">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset($produit->image) }}" alt="{{ $produit->nom }}"
                                    class="w-10 h-10 object-cover rounded-lg border border-gray-600">
                                <div>
                                    <h3 class="text-sm font-medium text-white">{{ $produit->nom }}</h3>
                                    <p class="text-xs text-gray-400">{{ $produit->marque->nom }} -
                                        {{ $produit->categorie->nom }}</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.stocks.create') }}?produit={{ $produit->id }}"
                                class="text-sm bg-purple-600 hover:bg-purple-700 text-white px-3 py-1 rounded transition duration-300">
                                Ajouter stock
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection
