@extends('admin.layouts.app')

@section('title', 'Nouvelle Catégorie - SoleBrand Admin')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- En-tête -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-white">Ajouter une nouvelle catégorie</h1>
            <p class="text-gray-400 mt-2">Créez une nouvelle catégorie pour organiser vos produits</p>
        </div>

        <!-- Formulaire -->
        <div class="bg-gray-800 rounded-lg shadow-md p-6 border border-gray-700">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <!-- Nom de la catégorie -->
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-300 mb-2">
                            Nom de la catégorie *
                        </label>
                        <input type="text" name="nom" id="nom" value="{{ old('nom') }}"
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400"
                            placeholder="Ex: Sneakers, Basketball, Running..." required>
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
                            class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400"
                            placeholder="Décrivez cette catégorie...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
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
                        Créer la catégorie
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
