<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - SoleBrand</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- En-tête -->
        <div>
            <div class="flex justify-center">
                <svg class="w-16 h-16 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                </svg>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
                SoleBrand Admin
            </h2>
            <p class="mt-2 text-center text-sm text-gray-400">
                Connectez-vous à votre espace d'administration
            </p>
        </div>

        <!-- Formulaire -->
        <form class="mt-8 space-y-6 bg-gray-800 p-8 rounded-lg shadow-lg border border-gray-700" method="POST" action="{{ route('admin.login') }}">
            @csrf

            <!-- Messages -->
            @if(session('status'))
                <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded">
                    @foreach($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="space-y-4">
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">
                        Adresse email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full px-3 py-3 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400 transition duration-300"
                        required
                        autofocus
                        placeholder="admin@solebrand.com">
                </div>

                <!-- Mot de passe -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">
                        Mot de passe
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="w-full px-3 py-3 bg-gray-700 border border-gray-600 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-white placeholder-gray-400 transition duration-300"
                        required
                        placeholder="Votre mot de passe">
                </div>
            </div>

            <!-- Options -->
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input
                        type="checkbox"
                        id="remember"
                        name="remember"
                        class="h-4 w-4 text-purple-500 focus:ring-purple-600 border-gray-600 bg-gray-700 rounded transition duration-300">
                    <label for="remember" class="ml-2 block text-sm text-gray-300">
                        Se souvenir de moi
                    </label>
                </div>

                <div class="text-sm">
                    <a href="{{ route('admin.password.request') }}" class="font-medium text-purple-400 hover:text-purple-300 transition duration-300">
                        Mot de passe oublié ?
                    </a>
                </div>
            </div>

            <!-- Bouton de connexion -->
            <button
                type="submit"
                class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 focus:ring-offset-gray-800 transition duration-300 transform hover:scale-105">
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <svg class="h-5 w-5 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                </span>
                Se connecter
            </button>

            <!-- Lien d'inscription -->
            <div class="text-center">
                <p class="text-sm text-gray-400">
                    Pas encore de compte ?
                    <a href="{{ route('admin.register') }}" class="font-medium text-purple-400 hover:text-purple-300 transition duration-300 ml-1">
                        S'inscrire
                    </a>
                </p>
            </div>
        </form>

        <!-- Compte de test -->
        <div class="bg-gray-800 p-4 rounded-lg border border-gray-700">
            <p class="text-sm text-gray-300 text-center">
                <strong class="text-purple-400">Compte de test :</strong><br>
                <span class="text-gray-400">Email: admin@solebrand.com</span><br>
                <span class="text-gray-400">Mot de passe: admin123</span>
            </p>
        </div>
    </div>
</body>
</html>
