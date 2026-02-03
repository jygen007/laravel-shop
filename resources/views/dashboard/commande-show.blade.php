<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex mb-8">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <a href="{{ route('accueil') }}"
                            class="text-violet-400 hover:text-violet-300 transition-colors duration-300">
                            Accueil
                        </a>
                    </li>
                    <li class="text-gray-500">/</li>
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="text-violet-400 hover:text-violet-300 transition-colors duration-300">
                            Tableau de bord
                        </a>
                    </li>
                    <li class="text-gray-500">/</li>
                    <li class="text-gray-300">Commande #{{ $commande->id }}</li>
                </ol>
            </nav>

            <div class="bg-gray-800 rounded-2xl shadow-2xl overflow-hidden">
                <!-- Header -->
                <div class="px-6 py-4 border-b border-gray-700">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <h1 class="text-2xl font-bold text-white">Commande #{{ $commande->id }}</h1>
                        <span
                            class="px-3 py-1 rounded-full text-sm font-medium mt-2 sm:mt-0
                            @if ($commande->status == 'livree') bg-green-500/20 text-green-400
                            @elseif($commande->status == 'expediee') bg-blue-500/20 text-blue-400
                            @elseif($commande->status == 'payée') bg-violet-500/20 text-violet-400
                            @elseif($commande->status == 'en_attente') bg-yellow-500/20 text-yellow-400
                            @else bg-red-500/20 text-red-400 @endif">
                            {{ $commande->status }}
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Informations commande -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="text-lg font-semibold text-white mb-4">Informations de la commande</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Date de commande</span>
                                    <span class="text-white">{{ $commande->date_commande }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Statut</span>
                                    <span class="text-white">{{ $commande->status }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Total</span>
                                    <span
                                        class="text-white font-semibold">{{ number_format($commande->total, 0, ',', ' ') }}
                                        Ar</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-white mb-4">Informations de livraison</h3>
                            <div class="space-y-3 text-gray-300">
                                <p>{{ Auth::user()->name }}</p>
                                <p>{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Produits de la commande -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-white mb-4">Produits commandés</h3>
                        <div class="space-y-4">
                            @foreach ($commande->produits as $produit)
                                <div class="flex items-center space-x-4 bg-gray-750 rounded-lg p-4">
                                    <div
                                        class="w-16 h-16 bg-gray-700 rounded-lg flex items-center justify-center flex-shrink-0">
                                        @if ($produit->image)
                                            <img src="{{ asset($produit->image) }}" alt="{{ $produit->nom }}"
                                                class="w-full h-full object-cover rounded-lg">
                                        @else
                                            <span class="text-gray-400 text-xs">Image</span>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-white">{{ $produit->nom }}</h4>
                                        <p class="text-gray-400 text-sm">{{ $produit->marque->nom }} -
                                            {{ $produit->modele }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-white font-semibold">
                                            {{ number_format($produit->pivot->prix_unitaire, 0, ',', ' ') }} Ar</p>
                                        <p class="text-gray-400 text-sm">Quantité: {{ $produit->pivot->quantite }}</p>
                                        <p class="text-violet-400 font-semibold">
                                            {{ number_format($produit->pivot->prix_unitaire * $produit->pivot->quantite, 0, ',', ' ') }}
                                            Ar
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Récapitulatif -->
                    <div class="bg-gray-750 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Récapitulatif</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Sous-total</span>
                                <span class="text-white">{{ number_format($commande->total, 0, ',', ' ') }} Ar</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Livraison</span>
                                <span class="text-green-400">Gratuite</span>
                            </div>
                            <div class="border-t border-gray-600 pt-3">
                                <div class="flex justify-between text-lg font-semibold">
                                    <span class="text-white">Total</span>
                                    <span class="text-violet-400">{{ number_format($commande->total, 0, ',', ' ') }}
                                        Ar</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-between items-center mt-8">
                        <a href="{{ route('dashboard') }}"
                            class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105">
                            ← Retour au tableau de bord
                        </a>

                        @if ($commande->status == 'en_attente')
                            <form action="{{ route('commande.annuler', $commande->id) }}" method="POST"
                                onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition-all duration-300 transform hover:scale-105">
                                    Annuler la commande
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
