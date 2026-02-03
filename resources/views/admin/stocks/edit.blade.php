@extends('admin.layouts.app')

@section('title', 'Modifier le Stock - SoleBrand Admin')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- En-tête -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-white">Modifier le stock</h1>
            <p class="text-gray-400 mt-2">Ajustez la quantité en stock pour le produit</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-gray-800 rounded-lg shadow-md p-6 border border-gray-700">
            <form action="{{ route('admin.stocks.update', $stock) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Informations produit -->
                    <div class="bg-gray-750 p-4 rounded-md border border-gray-600">
                        <h3 class="text-sm font-medium text-gray-300 mb-2">Produit</h3>
                        <div class="flex items-center space-x-3">
                            <img src="{{ $stock->produit->image ? asset($stock->produit->image) : asset('images/default-product.jpg') }}" alt="{{ $stock->produit->nom }}"
                                class="w-12 h-12 object-cover rounded-lg border border-gray-600">
                            <div>
                                <h4 class="font-medium text-white">{{ $stock->produit->nom }}</h4>
                                <p class="text-sm text-gray-400">{{ $stock->produit->marque->nom }} -
                                    {{ $stock->produit->categorie->nom }}</p>
                                <p class="text-sm text-gray-400">Modèle: {{ $stock->produit->modele }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quantité -->
                    <div>
                        <label for="quantite" class="block text-sm font-medium text-gray-300 mb-2">
                            Quantité en stock *
                        </label>
                        <input type="number" name="quantite" id="quantite" min="0"
                            value="{{ old('quantite', $stock->quantite) }}"
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white"
                            required>
                        @error('quantite')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <!-- Indicateur de niveau -->
                        <div class="mt-2">
                            @php
                                $niveau = $stock->niveau_stock;
                                $couleurs = [
                                    'epuise' => 'text-red-400 bg-red-900',
                                    'faible' => 'text-yellow-400 bg-yellow-900',
                                    'bon' => 'text-green-400 bg-green-900',
                                ];
                                $messages = [
                                    'epuise' => '⚠️ Produit épuisé',
                                    'faible' => '⚠️ Stock faible (moins de 10 unités)',
                                    'bon' => '✅ Stock suffisant',
                                ];
                            @endphp
                            <div class="text-xs {{ $couleurs[$niveau] }} px-2 py-1 rounded inline-block">
                                {{ $messages[$niveau] }}
                            </div>
                        </div>
                    </div>

                    <!-- Informations supplémentaires -->
                    <div class="bg-gray-750 p-4 rounded-md border border-gray-600">
                        <h3 class="text-sm font-medium text-gray-300 mb-2">Informations</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-400">
                            <div>
                                <span class="font-medium">Date de création:</span>
                                <p>{{ $stock->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div>
                                <span class="font-medium">Dernière modification:</span>
                                <p>{{ $stock->updated_at->format('d/m/Y à H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.stocks.index') }}"
                        class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-6 py-2 rounded-lg font-semibold transition duration-300">
                        Annuler
                    </a>
                    <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition duration-300">
                        Modifier le stock
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
