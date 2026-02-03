@extends('admin.layouts.app')

@section('title', 'Nouveau Produit - SoleBrand Admin')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- En-tête -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-white">Ajouter un nouveau produit</h1>
            <p class="text-gray-400 mt-2">Remplissez les informations de votre nouveau produit SoleBrand</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-gray-800 rounded-lg shadow-md p-6 border border-gray-700">
            <form action="{{ route('admin.produits.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Colonne gauche -->
                    <div class="space-y-6">
                        <!-- Nom du produit -->
                        <div>
                            <label for="nom" class="block text-sm font-medium text-gray-300 mb-2">
                                Nom du produit *
                            </label>
                            <input type="text" name="nom" id="nom" value="{{ old('nom') }}"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400"
                                required>
                            @error('nom')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Catégorie -->
                        <div>
                            <label for="categorie_id" class="block text-sm font-medium text-gray-300 mb-2">
                                Catégorie *
                            </label>
                            <select name="categorie_id" id="categorie_id"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white"
                                required>
                                <option value="" class="text-gray-400">Sélectionnez une catégorie</option>
                                @foreach ($categories as $categorie)
                                    <option value="{{ $categorie->id }}"
                                        {{ old('categorie_id') == $categorie->id ? 'selected' : '' }} class="text-white">
                                        {{ $categorie->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categorie_id')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Marque -->
                        <div>
                            <label for="marque_id" class="block text-sm font-medium text-gray-300 mb-2">
                                Marque *
                            </label>
                            <select name="marque_id" id="marque_id"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white"
                                required>
                                <option value="" class="text-gray-400">Sélectionnez une marque</option>
                                @foreach ($marques as $marque)
                                    <option value="{{ $marque->id }}"
                                        {{ old('marque_id') == $marque->id ? 'selected' : '' }} class="text-white">
                                        {{ $marque->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('marque_id')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Modèle -->
                        <div>
                            <label for="modele" class="block text-sm font-medium text-gray-300 mb-2">
                                Modèle
                            </label>
                            <input type="text" name="modele" id="modele" value="{{ old('modele') }}"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400">
                            @error('modele')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Colonne droite -->
                    <div class="space-y-6">
                        <!-- Prix -->
                        <div>
                            <label for="prix" class="block text-sm font-medium text-gray-300 mb-2">
                                Prix (Ar) *
                            </label>
                            <input type="number" name="prix" id="prix" step="0.01" min="0"
                                value="{{ old('prix') }}"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400"
                                required>
                            @error('prix')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Couleur -->
                        <div>
                            <label for="couleur" class="block text-sm font-medium text-gray-300 mb-2">
                                Couleur
                            </label>
                            <input type="text" name="couleur" id="couleur" value="{{ old('couleur') }}"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400">
                            @error('couleur')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Taille -->
                        <div>
                            <label for="taille" class="block text-sm font-medium text-gray-300 mb-2">
                                Taille
                            </label>
                            <input type="text" name="taille" id="taille" value="{{ old('taille') }}"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400">
                            @error('taille')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Image -->
                        <div>
                            <label for="image" class="block text-sm font-medium text-gray-300 mb-2">
                                Image du produit
                            </label>
                            <input type="file" name="image" id="image" accept="image/*"
                                class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-purple-600 file:text-white hover:file:bg-purple-700">
                            <p class="text-xs text-gray-400 mt-1">Formats acceptés: JPEG, PNG, JPG, GIF, WEBP (max 2MB)</p>
                            @error('image')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Boutons -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.produits.index') }}"
                        class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-6 py-2 rounded-lg font-semibold transition duration-300">
                        Annuler
                    </a>
                    <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition duration-300">
                        Créer le produit
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
