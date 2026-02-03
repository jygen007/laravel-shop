@extends('admin.layouts.app')

@section('title', 'Détail Commande #' . $commande->id . ' - SoleBrand Admin')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- En-tête -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-white">Commande #{{ $commande->id }}</h1>
                <p class="text-gray-400 mt-2">Détails de la commande passée le
                    {{ $commande->date_commande->format('d/m/Y à H:i') }}</p>
            </div>
            <a href="{{ route('admin.commandes.index') }}"
                class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-6 py-2 rounded-lg font-semibold transition duration-300">
                Retour aux commandes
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Colonne gauche : Informations -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Produits de la commande -->
                <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-700">
                        <h2 class="text-xl font-semibold text-white">Produits commandés</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            @foreach ($commande->produits as $produit)
                                <div
                                    class="flex items-center justify-between p-4 bg-gray-750 rounded-lg border border-gray-600">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ $produit->image ? asset($produit->image) : asset('images/default-product.jpg') }}" alt="{{ $produit->nom }}"
                                            class="w-16 h-16 object-cover rounded-lg border border-gray-600">
                                        <div>
                                            <h3 class="font-medium text-white">{{ $produit->nom }}</h3>
                                            <p class="text-sm text-gray-400">{{ $produit->marque->nom }} -
                                                {{ $produit->categorie->nom }}</p>
                                            <p class="text-sm text-gray-400">Taille: {{ $produit->pivot->taille ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-medium text-white">
                                            {{ number_format($produit->pivot->prix_unitaire, 2, ',', ' ') }} Ar</p>
                                        <p class="text-sm text-gray-400">Quantité: {{ $produit->pivot->quantite }}</p>
                                        <p class="font-medium text-white mt-1">
                                            {{ number_format($produit->pivot->prix_unitaire * $produit->pivot->quantite, 2, ',', ' ') }}
                                            Ar
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Total -->
                        <div class="mt-6 pt-6 border-t border-gray-700">
                            <div class="flex justify-between items-center text-lg font-semibold">
                                <span class="text-white">Total de la commande:</span>
                                <span class="text-xl text-purple-400">{{ number_format($commande->total, 2, ',', ' ') }}
                                    Ar</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informations client -->
                <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-700">
                        <h2 class="text-xl font-semibold text-white">Informations client</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h3 class="font-medium text-white mb-2">Coordonnées</h3>
                                <p class="text-gray-400"><strong>Nom:</strong> {{ $commande->user->name }}</p>
                                <p class="text-gray-400"><strong>Email:</strong> {{ $commande->user->email }}</p>
                                <p class="text-gray-400"><strong>Client depuis:</strong>
                                    {{ $commande->user->created_at->format('d/m/Y') }}</p>
                            </div>
                            <div>
                                <h3 class="font-medium text-white mb-2">Historique commandes</h3>
                                <p class="text-gray-400"><strong>Total commandes:</strong>
                                    {{ $commande->user->commandes->count() }}</p>
                                <p class="text-gray-400"><strong>Dernière commande:</strong>
                                    {{ $commande->user->commandes->max('created_at')?->format('d/m/Y') ?? 'Aucune' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Colonne droite : Actions et statut -->
            <div class="space-y-6">
                <!-- Statut de la commande -->
                <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-700">
                        <h2 class="text-xl font-semibold text-white">Statut de la commande</h2>
                    </div>
                    <div class="p-6">
                        @php
                            $statusColors = [
                                'en_attente' => 'bg-yellow-900 text-yellow-200 border-yellow-700',
                                'payée' => 'bg-blue-900 text-blue-200 border-blue-700',
                                'livrée' => 'bg-green-900 text-green-200 border-green-700',
                                'annulée' => 'bg-red-900 text-red-200 border-red-700',
                            ];
                            $statusLabels = [
                                'en_attente' => 'En attente',
                                'payée' => 'Payée',
                                'livrée' => 'Livrée',
                                'annulée' => 'Annulée',
                            ];
                        @endphp

                        <div class="mb-4 p-4 rounded-lg border {{ $statusColors[$commande->status] }}">
                            <p class="text-lg font-semibold text-center">{{ $statusLabels[$commande->status] }}</p>
                        </div>

                        <!-- Formulaire de changement de statut -->
                        <form action="{{ route('admin.commandes.updateStatus', $commande) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="space-y-3">
                                <label for="status" class="block text-sm font-medium text-gray-300">Changer le
                                    statut:</label>
                                <select name="status" id="status"
                                    class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white">
                                    <option value="en_attente" {{ $commande->status == 'en_attente' ? 'selected' : '' }}>En
                                        attente</option>
                                    <option value="payée" {{ $commande->status == 'payée' ? 'selected' : '' }}>Payée
                                    </option>
                                    <option value="livrée" {{ $commande->status == 'livrée' ? 'selected' : '' }}>Livrée
                                    </option>
                                    <option value="annulée" {{ $commande->status == 'annulée' ? 'selected' : '' }}>Annulée
                                    </option>
                                </select>
                                <button type="submit"
                                    class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-md transition duration-300">
                                    Mettre à jour le statut
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Informations commande -->
                <div class="bg-gray-800 rounded-lg shadow-md border border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-700">
                        <h2 class="text-xl font-semibold text-white">Informations commande</h2>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">N° Commande:</span>
                                <span class="font-medium text-white">#{{ $commande->id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Date commande:</span>
                                <span
                                    class="font-medium text-white">{{ $commande->date_commande->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Nb produits:</span>
                                <span class="font-medium text-white">{{ $commande->produits->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Total produits:</span>
                                <span class="font-medium text-white">{{ number_format($commande->total, 2, ',', ' ') }}
                                    Ar</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Créée le:</span>
                                <span
                                    class="font-medium text-white">{{ $commande->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Modifiée le:</span>
                                <span
                                    class="font-medium text-white">{{ $commande->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
