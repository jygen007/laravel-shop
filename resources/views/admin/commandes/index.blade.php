@extends('admin.layouts.app')

@section('title', 'Gestion des Commandes - SoleBrand Admin')

@section('content')
    <!-- En-tête -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white">Gestion des Commandes</h1>
        <p class="text-gray-400 mt-2">Visualisez et gérez les commandes de vos clients</p>
    </div>

    <!-- Cartes de statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-gray-700 text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">Total</p>
                    <p class="text-lg font-bold text-white">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-yellow-900 text-yellow-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">En attente</p>
                    <p class="text-lg font-bold text-white">{{ $stats['en_attente'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow p-4 border border-gray-700">
            <div class="flex items-center">
                <div class="p-2 rounded-full bg-blue-900 text-blue-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-400">Payées</p>
                    <p class="text-lg font-bold text-white">{{ $stats['payees'] }}</p>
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
                    <p class="text-sm font-medium text-gray-400">Livrées</p>
                    <p class="text-lg font-bold text-white">{{ $stats['livrees'] }}</p>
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
                    <p class="text-sm font-medium text-gray-400">Annulées</p>
                    <p class="text-lg font-bold text-white">{{ $stats['annulees'] }}</p>
                </div>
            </div>
        </div>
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

    <!-- Tableau des commandes -->
    <div class="bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Commande
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Client
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Statut
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Total
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-gray-800 divide-y divide-gray-700">
                    @forelse($commandes as $commande)
                        <tr class="hover:bg-gray-750 transition duration-300">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-white">
                                    #{{ $commande->id }}
                                </div>
                                <div class="text-sm text-gray-400">
                                    {{ $commande->produits->count() }} produit(s)
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-white">
                                    {{ $commande->user->name }}
                                </div>
                                <div class="text-sm text-gray-400">
                                    {{ $commande->user->email }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                {{ $commande->date_commande->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'en_attente' => 'bg-yellow-900 text-yellow-200',
                                        'payée' => 'bg-blue-900 text-blue-200',
                                        'livrée' => 'bg-green-900 text-green-200',
                                        'annulée' => 'bg-red-900 text-red-200',
                                    ];
                                    $statusLabels = [
                                        'en_attente' => 'En attente',
                                        'payée' => 'Payée',
                                        'livrée' => 'Livrée',
                                        'annulée' => 'Annulée',
                                    ];
                                @endphp
                                <span
                                    class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$commande->status] }}">
                                    {{ $statusLabels[$commande->status] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                {{ number_format($commande->total, 2, ',', ' ') }} Ar
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-3">
                                    <a href="{{ route('admin.commandes.show', $commande) }}"
                                        class="flex items-center text-blue-400 hover:text-blue-300 transition duration-300"
                                        title="Voir les détails">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span class="hidden lg:inline">Détails</span>
                                    </a>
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
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    <p class="text-lg text-white">Aucune commande trouvée</p>
                                    <p class="text-gray-400 mt-2">Les commandes de vos clients apparaîtront ici</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination Safe -->
    @if (method_exists($commandes, 'links') && $commandes->hasPages())
        <div class="mt-6">
            {{ $commandes->links() }}
        </div>
    @endif
@endsection
