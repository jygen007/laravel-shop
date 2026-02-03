@extends('admin.layouts.app')

@section('title', 'Modifier la Catégorie - SoleBrand Admin')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- En-tête -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-white">Modifier la catégorie</h1>
            <p class="text-gray-400 mt-2">Modifiez les informations de votre catégorie</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-gray-800 rounded-lg shadow-md p-6 border border-gray-700">
            <form action="{{ route('admin.categories.update', $categorie) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- Nom de la catégorie -->
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-300 mb-2">
                            Nom de la catégorie *
                        </label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom', $categorie->nom) }}"
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white"
                            required>
                        @error('nom')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                            Description
                        </label>
                        <textarea name="description" id="description" rows="4"
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white">{{ old('description', $categorie->description) }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Informations supplémentaires -->
                    <div class="bg-gray-750 p-4 rounded-md border border-gray-600">
                        <h3 class="text-sm font-medium text-gray-300 mb-2">Informations</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-400">
                            <div>
                                <span class="font-medium">Date de création:</span>
                                <p>{{ $categorie->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div>
                                <span class="font-medium">Dernière modification:</span>
                                <p>{{ $categorie->updated_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div class="col-span-2">
                                <span class="font-medium">Nombre de produits:</span>
                                <p>{{ $categorie->produits_count }} produit(s)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="mt-8 flex justify-end space-x-4">
                    <a href="{{ route('admin.categories.index') }}"
                        class="bg-gray-700 hover:bg-gray-600 text-gray-300 px-6 py-2 rounded-lg font-semibold transition duration-300">
                        Annuler
                    </a>
                    <button type="submit"
                        class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-semibold transition duration-300">
                        Modifier la catégorie
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
