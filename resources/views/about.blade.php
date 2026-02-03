<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
        <!-- Hero Section -->
        <div class="relative py-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="about-hero">
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                        Notre <span class="text-violet-500">Histoire</span>
                    </h1>
                    <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                        SoleBrand - Redéfinir l'excellence dans le monde de la sneaker depuis 2018
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <!-- Mission Section -->
            <div class="grid lg:grid-cols-2 gap-12 items-center mb-20 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="mission-section">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                        Notre <span class="text-violet-500">Mission</span>
                    </h2>
                    <p class="text-gray-300 text-lg leading-relaxed mb-6">
                        Chez SoleBrand, nous croyons que chaque paire de sneakers raconte une histoire.
                        Notre mission est de connecter les passionnés avec les modèles les plus exclusifs
                        et tendance, tout en garantissant une expérience d'achat exceptionnelle.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-violet-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-300">Authenticité garantie à 100%</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-violet-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-300">Livraison express mondiale</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-violet-600 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-gray-300">Service client 24/7</span>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-800 rounded-2xl p-8 shadow-2xl">
                    <img src="/images/photo.png"
                         alt="Notre équipe SoleBrand"
                         class="w-full h-64 object-cover rounded-xl">
                </div>
            </div>

            <!-- Values Section -->
            <div class="mb-20 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="values-section">
                <h2 class="text-3xl md:text-4xl font-bold text-white text-center mb-12">
                    Nos <span class="text-violet-500">Valeurs</span>
                </h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-2">
                        <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Authenticité</h3>
                        <p class="text-gray-400">
                            Chaque produit est rigoureusement authentifié par nos experts.
                            Nous garantissons l'origine et la qualité de chaque paire.
                        </p>
                    </div>
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-2">
                        <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Communauté</h3>
                        <p class="text-gray-400">
                            Nous construisons une communauté de passionnés qui partagent
                            la même passion pour la culture sneaker et le style de vie urbain.
                        </p>
                    </div>
                    <div class="bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-violet-500/10 transition-all duration-300 transform hover:-translate-y-2">
                        <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-3">Innovation</h3>
                        <p class="text-gray-400">
                            Toujours à la pointe des tendances, nous repoussons les limites
                            pour offrir les modèles les plus exclusifs et innovants.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="bg-gray-800 rounded-2xl p-8 mb-20 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="stats-section">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div>
                        <div class="text-3xl md:text-4xl font-bold text-violet-400 mb-2">50K+</div>
                        <div class="text-gray-400">Clients Satisfaits</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-bold text-violet-400 mb-2">120+</div>
                        <div class="text-gray-400">Marques Partners</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-bold text-violet-400 mb-2">15</div>
                        <div class="text-gray-400">Pays Desservis</div>
                    </div>
                    <div>
                        <div class="text-3xl md:text-4xl font-bold text-violet-400 mb-2">24/7</div>
                        <div class="text-gray-400">Support Client</div>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="team-section">
                <h2 class="text-3xl md:text-4xl font-bold text-white text-center mb-12">
                    Notre <span class="text-violet-500">Équipe</span>
                </h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-32 h-32 bg-gray-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl text-gray-400">👨‍💼</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">Tiavina sarah</h3>
                        <p class="text-violet-400 mb-3">CEO & Fondatrice</p>
                        <p class="text-gray-400 text-sm">
                            Passionnée de sneakers depuis son adolescence, Tiavina a fondé SoleBrand
                            avec une vision claire : démocratiser l'accès aux modèles exclusifs.
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="w-32 h-32 bg-gray-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl text-gray-400">👩‍💻</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">Miora</h3>
                        <p class="text-violet-400 mb-3">Directrice Artistique</p>
                        <p class="text-gray-400 text-sm">
                            Ancienne designer chez Nike, Miora apporte son expertise
                            et son œil avisé pour sélectionner les modèles les plus tendance.
                        </p>
                    </div>
                    <div class="text-center">
                        <div class="w-32 h-32 bg-gray-700 rounded-full mx-auto mb-4 flex items-center justify-center">
                            <span class="text-2xl text-gray-400">👨‍💼</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white mb-2">Mickaël</h3>
                        <p class="text-violet-400 mb-3">Responsable Authentification</p>
                        <p class="text-gray-400 text-sm">
                            Expert en authentification avec 10 ans d'expérience, Mickaël garantit
                            l'authenticité de chaque produit dans notre catalogue.
                        </p>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="text-center mt-20 opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="cta-section">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    Prêt à trouver votre <span class="text-violet-500">paire parfaite</span> ?
                </h2>
                <p class="text-gray-300 text-lg mb-8 max-w-2xl mx-auto">
                    Rejoignez la communauté SoleBrand et découvrez notre sélection exclusive
                    de sneakers authentiques et tendance.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('produit') }}"
                       class="bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold py-3 px-8 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20">
                        Découvrir nos produits
                    </a>
                    <a href="{{ route('accueil') }}"
                       class="bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-8 rounded-xl transition-all duration-300 transform hover:scale-105">
                        Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour les animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée séquentielle
            const sections = [
                'about-hero',
                'mission-section',
                'values-section',
                'stats-section',
                'team-section',
                'cta-section'
            ];

            sections.forEach((sectionId, index) => {
                setTimeout(() => {
                    const element = document.getElementById(sectionId);
                    if (element) {
                        element.classList.remove('opacity-0', 'translate-y-6');
                        element.classList.add('opacity-100', 'translate-y-0');
                    }
                }, 300 + (index * 200));
            });

            // Effets hover sur les cartes
            const cards = document.querySelectorAll('.bg-gray-800');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>

    <style>
        .bg-gradient-to-br {
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Amélioration des ombres */
        .shadow-2xl {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .hover\:shadow-violet-500\/10:hover {
            box-shadow: 0 25px 50px -12px rgba(139, 92, 246, 0.1);
        }
    </style>
</x-app-layout>
