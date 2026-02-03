<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
        <!-- Hero Section -->
        <div class="relative py-12 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="dashboard-hero">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                        <div>
                            <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                                Sécurité 🔒
                            </h1>
                            <p class="text-gray-300">Gérez la sécurité de votre compte</p>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <div class="flex items-center space-x-3 bg-gray-800 rounded-2xl px-6 py-3">
                                <div class="w-12 h-12 bg-violet-600 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-white font-semibold">{{ Auth::user()->name }}</p>
                                    <p class="text-gray-400 text-sm">Membre depuis {{ Auth::user()->created_at->format('m/Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="grid lg:grid-cols-4 gap-8">
                <!-- Sidebar Navigation -->
                <div class="lg:col-span-1 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="sidebar">
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl sticky top-6">
                        <!-- Profil Utilisateur -->
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-violet-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-white text-2xl font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                            <h2 class="text-xl font-bold text-white">{{ Auth::user()->name }}</h2>
                            <p class="text-gray-400 text-sm">{{ Auth::user()->email }}</p>
                            <p class="text-violet-400 text-sm mt-2">Membre Premium</p>
                        </div>

                        <!-- Menu Navigation -->
                        <nav class="space-y-2">
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                <span>Vue d'Ensemble</span>
                            </a>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Mon Profil</span>
                            </a>

                            <a href="{{ route('dashboard.commandes') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <span>Mes Commandes</span>
                            </a>

                            <a href="{{ route('dashboard.favoris') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                                <span>Mes Favoris</span>
                            </a>

                            <a href="{{ route('dashboard.securite') }}"
                               class="flex items-center space-x-3 p-3 text-white bg-violet-600 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span>Sécurité</span>
                            </a>

                            <a href="{{ route('dashboard.support') }}"
                               class="flex items-center space-x-3 p-3 text-gray-300 hover:text-white hover:bg-gray-700 rounded-lg transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Support</span>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3 space-y-8">
                    <!-- Statut Sécurité -->
                    <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="security-status">
                        <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6">Statut de Sécurité</h2>
                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="bg-gray-750 rounded-xl p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="text-white font-semibold">Mot de passe</h3>
                                        <span class="px-3 py-1 bg-green-500/20 text-green-400 text-sm rounded-full">Fort</span>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">Dernière modification : 15 Jan 2024</p>
                                    <button class="bg-violet-600 hover:bg-violet-700 text-white px-6 py-2 rounded-lg font-semibold transition-all duration-300">
                                        Modifier
                                    </button>
                                </div>

                                <div class="bg-gray-750 rounded-xl p-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <h3 class="text-white font-semibold">Authentification à deux facteurs</h3>
                                        <span class="px-3 py-1 bg-yellow-500/20 text-yellow-400 text-sm rounded-full">Inactif</span>
                                    </div>
                                    <p class="text-gray-400 text-sm mb-4">Ajoutez une couche de sécurité supplémentaire</p>
                                    <button class="bg-violet-600 hover:bg-violet-700 text-white px-6 py-2 rounded-lg font-semibold transition-all duration-300">
                                        Activer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sessions Actives -->
                    <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="active-sessions">
                        <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6">Sessions Actives</h2>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-gray-750 rounded-xl">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-violet-600 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-white font-semibold">Chrome sur Windows</p>
                                            <p class="text-gray-400 text-sm">Antananarivo, Madagascar • Actuel</p>
                                        </div>
                                    </div>
                                    <span class="text-green-400 text-sm font-semibold">En ligne</span>
                                </div>

                                <div class="flex items-center justify-between p-4 bg-gray-750 rounded-xl">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-white font-semibold">Safari sur iPhone</p>
                                            <p class="text-gray-400 text-sm">Antananarivo, Madagascar • Dernier accès: 2h</p>
                                        </div>
                                    </div>
                                    <button class="text-red-400 hover:text-red-300 text-sm font-semibold transition-colors duration-300">
                                        Déconnecter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historique de Connexion -->
                    <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="login-history">
                        <div class="bg-gray-800 rounded-2xl p-6 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6">Historique de Connexion</h2>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-4 bg-gray-750 rounded-lg">
                                    <div>
                                        <p class="text-white font-medium">Connexion réussie</p>
                                        <p class="text-gray-400 text-sm">Chrome • Windows • Antananarivo</p>
                                    </div>
                                    <span class="text-gray-400 text-sm">Aujourd'hui, 14:30</span>
                                </div>

                                <div class="flex items-center justify-between p-4 bg-gray-750 rounded-lg">
                                    <div>
                                        <p class="text-white font-medium">Connexion réussie</p>
                                        <p class="text-gray-400 text-sm">Safari • iPhone • Antananarivo</p>
                                    </div>
                                    <span class="text-gray-400 text-sm">Hier, 09:15</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour les animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = [
                'dashboard-hero',
                'sidebar',
                'security-status',
                'active-sessions',
                'login-history'
            ];

            sections.forEach((sectionId, index) => {
                setTimeout(() => {
                    const element = document.getElementById(sectionId);
                    if (element) {
                        element.classList.remove('opacity-0', 'translate-y-6');
                        element.classList.add('opacity-100', 'translate-y-0');
                    }
                }, 300 + (index * 150));
            });
        });
    </script>
</x-app-layout>
