@extends('admin.layouts.app')

@section('title', 'Tableau de bord - SoleBrand Admin')

@section('content')
<!-- En-tête de page -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-white">Tableau de bord</h1>
    <p class="text-gray-400 mt-2">Vue d'ensemble de votre activité SoleBrand</p>
</div>

<!-- Cartes de statistiques -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Carte Produits -->
    <div class="bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:bg-gray-750 transition duration-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-900 text-purple-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-400">Total Produits</p>
                <p class="text-2xl font-bold text-white">{{ $stats['total_produits'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $stats['produits_sans_stock'] ?? 0 }} sans stock</p>
            </div>
        </div>
    </div>

    <!-- Carte Commandes -->
    <div class="bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:bg-gray-750 transition duration-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-900 text-blue-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-400">Total Commandes</p>
                <p class="text-2xl font-bold text-white">{{ $stats['total_commandes'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ $stats['commandes_en_attente'] ?? 0 }} en attente</p>
            </div>
        </div>
    </div>

    <!-- Carte Revenus -->
    <div class="bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:bg-gray-750 transition duration-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-900 text-green-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-400">Revenu Total</p>
                <p class="text-2xl font-bold text-white">{{ number_format($stats['revenu_total'] ?? 0, 2, ',', ' ') }} Ar</p>
                <p class="text-xs text-gray-500 mt-1">Commandes payées</p>
            </div>
        </div>
    </div>

    <!-- Carte Clients -->
    <div class="bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-yellow-500 hover:bg-gray-750 transition duration-300">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-900 text-yellow-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-400">Clients</p>
                <p class="text-2xl font-bold text-white">{{ $stats['total_clients'] ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-1">Utilisateurs inscrits</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Section produits populaires -->
    <div class="bg-gray-800 rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-700">
            <h2 class="text-xl font-semibold text-white flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
                Produits les plus populaires
            </h2>
        </div>
        <div class="p-6">
            @if(isset($produits_populaires) && $produits_populaires->count() > 0)
                <div class="space-y-4">
                    @foreach($produits_populaires as $produit)
                    <div class="flex items-center justify-between p-3 bg-gray-750 rounded-lg hover:bg-gray-700 transition duration-300">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-bold">{{ $loop->iteration }}</span>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-white">{{ $produit->nom ?? 'Produit inconnu' }}</h3>
                                <p class="text-xs text-gray-400">ID: #{{ $produit->id ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-green-400">{{ $produit->total_vendu ?? 0 }} unités</p>
                            <p class="text-xs text-gray-400">vendues</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <p class="text-gray-400">Aucune vente enregistrée</p>
                    <p class="text-gray-500 text-sm mt-2">Les produits populaires apparaîtront ici</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Section alertes stock -->
    <div class="bg-gray-800 rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-700">
            <h2 class="text-xl font-semibold text-white flex items-center">
                <svg class="w-5 h-5 mr-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Alertes de stock
            </h2>
        </div>
        <div class="p-6">
            @if(isset($alertes_stock) && $alertes_stock->count() > 0)
                <div class="space-y-3">
                    @foreach($alertes_stock as $stock)
                    <div class="flex items-center justify-between p-3 bg-red-900/20 border border-red-800 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                            <div>
                                <h3 class="text-sm font-medium text-white">{{ $stock->produit->nom ?? 'Produit inconnu' }}</h3>
                                <p class="text-xs text-gray-400">Stock restant</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold {{ ($stock->quantite ?? 0) == 0 ? 'text-red-400' : 'text-yellow-400' }}">
                                {{ $stock->quantite ?? 0 }} unités
                            </p>
                            <p class="text-xs text-gray-400">
                                {{ ($stock->quantite ?? 0) == 0 ? 'Épuisé' : 'Stock faible' }}
                            </p>
                        </div>
                    </div>
                    @endforeach

                    @if(($stats['stock_faible'] ?? 0) > 5 || ($stats['stock_epuise'] ?? 0) > 5)
                    <div class="text-center pt-2">
                        <a href="{{ route('admin.stocks.index') }}" class="text-purple-400 hover:text-purple-300 text-sm font-medium">
                            Voir toutes les alertes ({{ ($stats['stock_faible'] ?? 0) + ($stats['stock_epuise'] ?? 0) }} au total)
                        </a>
                    </div>
                    @endif
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="w-12 h-12 text-green-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-gray-400">Aucune alerte de stock</p>
                    <p class="text-gray-500 text-sm mt-2">Tous les stocks sont suffisants</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Section commandes récentes -->
<div class="bg-gray-800 rounded-lg shadow-md">
    <div class="px-6 py-4 border-b border-gray-700">
        <h2 class="text-xl font-semibold text-white flex items-center">
            <svg class="w-5 h-5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Commandes récentes
        </h2>
    </div>
    <div class="p-6">
        @if(isset($commandes_recentes) && $commandes_recentes->count() > 0)
            <div class="space-y-4">
                @foreach($commandes_recentes as $commande)
                <div class="flex items-center justify-between p-4 bg-gray-750 rounded-lg hover:bg-gray-700 transition duration-300">
                    <div class="flex items-center space-x-4">
                        <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-bold">#{{ $commande->id ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-white">{{ $commande->user->name ?? 'Utilisateur inconnu' }}</h3>
                            <p class="text-xs text-gray-400">{{ $commande->produits->count() ?? 0 }} produit(s)</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-white">{{ number_format($commande->total ?? 0, 2, ',', ' ') }} Ar</p>
                        @php
                            $status = $commande->status ?? 'en_attente';
                            $statusColors = [
                                'en_attente' => 'bg-yellow-900 text-yellow-200',
                                'payée' => 'bg-blue-900 text-blue-200',
                                'livrée' => 'bg-green-900 text-green-200',
                                'annulée' => 'bg-red-900 text-red-200'
                            ];
                            $statusLabels = [
                                'en_attente' => 'En attente',
                                'payée' => 'Payée',
                                'livrée' => 'Livrée',
                                'annulée' => 'Annulée'
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs rounded-full {{ $statusColors[$status] ?? 'bg-gray-700 text-gray-300' }}">
                            {{ $statusLabels[$status] ?? 'Inconnu' }}
                        </span>
                    </div>
                </div>
                @endforeach

                <div class="text-center pt-2">
                    <a href="{{ route('admin.commandes.index') }}" class="text-purple-400 hover:text-purple-300 text-sm font-medium">
                        Voir toutes les commandes
                    </a>
                </div>
            </div>
        @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="text-gray-400">Aucune commande récente</p>
                <p class="text-gray-500 text-sm mt-2">Les nouvelles commandes apparaîtront ici</p>
            </div>
        @endif
    </div>
</div>

<!-- Section statistiques détaillées -->
<div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-gray-800 rounded-lg p-4 text-center">
        <p class="text-2xl font-bold text-white">{{ $stats['total_categories'] ?? 0 }}</p>
        <p class="text-sm text-gray-400">Catégories</p>
    </div>
    <div class="bg-gray-800 rounded-lg p-4 text-center">
        <p class="text-2xl font-bold text-white">{{ $stats['total_marques'] ?? 0 }}</p>
        <p class="text-sm text-gray-400">Marques</p>
    </div>
    <div class="bg-gray-800 rounded-lg p-4 text-center">
        <p class="text-2xl font-bold text-white">{{ $stats['commandes_payees'] ?? 0 }}</p>
        <p class="text-sm text-gray-400">Commandes payées</p>
    </div>
    <div class="bg-gray-800 rounded-lg p-4 text-center">
        <p class="text-2xl font-bold text-white">{{ $stats['commandes_livrees'] ?? 0 }}</p>
        <p class="text-sm text-gray-400">Commandes livrées</p>
    </div>
</div>
@endsection
