<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin SoleBrand')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-900">
    <!-- Navbar Admin -->
    <nav class="bg-gray-800 shadow-lg sticky top-0 z-50 border-b border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo et titre -->
                <div class="flex items-center">
                    <svg class="w-8 h-8 text-purple-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z" />
                    </svg>
                    <span class="font-bold text-xl text-white">SoleBrand Admin</span>
                </div>

                <!-- Menu utilisateur -->
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300 hidden sm:block">
                        Bonjour, {{ Auth::guard('admin')->user()->name }}
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="flex items-center text-gray-300 hover:text-purple-400 transition duration-300">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span class="hidden sm:block">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 shadow-lg min-h-screen sticky top-16 border-r border-gray-700">
            <nav class="mt-6">
                <!-- Tableau de bord -->
                <div class="px-4 py-3">
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-4 py-3 text-gray-300 rounded-lg transition duration-300
                              {{ request()->routeIs('admin.dashboard') ? 'bg-purple-900 text-purple-300 border-l-4 border-purple-500' : 'hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Tableau de bord
                    </a>
                </div>

                <div class="px-4 py-3">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Gestion</p>
                </div>

                <!-- Navigation -->
                <div class="px-4 space-y-1">
                    <a href="{{ route('admin.produits.index') }}"
                        class="flex items-center px-4 py-3 text-gray-300 rounded-lg transition duration-300
                              {{ request()->routeIs('admin.produits.*') ? 'bg-purple-900 text-purple-300 border-l-4 border-purple-500' : 'hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        Produits
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                        class="flex items-center px-4 py-3 text-gray-300 rounded-lg transition duration-300
                              {{ request()->routeIs('admin.categories.*') ? 'bg-purple-900 text-purple-300 border-l-4 border-purple-500' : 'hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Catégories
                    </a>

                    <a href="{{ route('admin.marques.index') }}"
                        class="flex items-center px-4 py-3 text-gray-300 rounded-lg transition duration-300
                              {{ request()->routeIs('admin.marques.*') ? 'bg-purple-900 text-purple-300 border-l-4 border-purple-500' : 'hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        Marques
                    </a>

                    <a href="{{ route('admin.commandes.index') }}"
                        class="flex items-center px-4 py-3 text-gray-300 rounded-lg transition duration-300
                              {{ request()->routeIs('admin.commandes.*') ? 'bg-purple-900 text-purple-300 border-l-4 border-purple-500' : 'hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Commandes
                    </a>

                    <a href="{{ route('admin.stocks.index') }}"
                        class="flex items-center px-4 py-3 text-gray-300 rounded-lg transition duration-300
                              {{ request()->routeIs('admin.stocks.*') ? 'bg-purple-900 text-purple-300 border-l-4 border-purple-500' : 'hover:bg-gray-700 hover:text-white' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Stocks
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Contenu principal -->
        <main class="flex-1 p-6">

            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss ONLY real flash messages (not table badges)
            const flashMessages = document.querySelectorAll(
                'main > .bg-green-900, main > .bg-red-900, main > div > .bg-green-900, main > div > .bg-red-900'
                );
            flashMessages.forEach(message => {
                // Vérifier que c'est un message flash (contient un SVG et du texte)
                const hasSvg = message.querySelector('svg');
                const hasSubstantialText = message.textContent && message.textContent.trim().length > 20;

                if (hasSvg && hasSubstantialText) {
                    setTimeout(() => {
                        message.style.transition = 'opacity 0.5s';
                        message.style.opacity = '0';
                        setTimeout(() => {
                            if (message.parentNode) {
                                message.remove();
                            }
                        }, 500);
                    }, 5000);
                }
            });
        });
    </script>
</body>

</html>
