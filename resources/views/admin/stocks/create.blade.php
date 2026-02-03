@extends('admin.layouts.app')

@section('title', 'Nouveau Stock - SoleBrand Admin')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- En-tête -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-white">Ajouter un nouveau stock</h1>
            <p class="text-gray-400 mt-2">Assignez un stock à un produit</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-gray-800 rounded-lg shadow-md p-6 border border-gray-700">
            <form action="{{ route('admin.stocks.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <!-- Sélection du produit -->
                    <div>
                        <label for="produit_id" class="block text-sm font-medium text-gray-300 mb-2">
                            Produit *
                        </label>
                        <select name="produit_id" id="produit_id"
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white"
                            required>
                            <option value="" class="text-gray-400">Sélectionnez un produit</option>
                            @foreach ($produits as $produit)
                                <option value="{{ $produit->id }}"
                                    {{ request('produit') == $produit->id ? 'selected' : '' }} class="text-white">
                                    {{ $produit->nom }} ({{ $produit->marque->nom }})
                                </option>
                            @endforeach
                        </select>
                        @error('produit_id')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Quantité -->
                    <div>
                        <label for="quantite" class="block text-sm font-medium text-gray-300 mb-2">
                            Quantité en stock *
                        </label>
                        <input type="number" name="quantite" id="quantite" min="0" value="{{ old('quantite', 0) }}"
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white"
                            required>
                        @error('quantite')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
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
                        Créer le stock
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
