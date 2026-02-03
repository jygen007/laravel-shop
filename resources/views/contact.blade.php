<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-800">
        <!-- Hero Section -->
        <div class="relative py-20 overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="contact-hero">
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                        Contactez-<span class="text-violet-500">nous</span>
                    </h1>
                    <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                        Nous sommes là pour répondre à toutes vos questions et vous accompagner dans votre expérience SoleBrand
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
            <div class="grid lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="contact-form">
                    <div class="bg-gray-800 rounded-2xl p-8 shadow-2xl">
                        <h2 class="text-2xl font-bold text-white mb-6 flex items-center space-x-2">
                            <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>Envoyez-nous un message</span>
                        </h2>

                        <form class="space-y-6">
                            @csrf
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="prenom" class="block text-sm font-medium text-gray-300 mb-2">Prénom</label>
                                    <input type="text" id="prenom" name="prenom"
                                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300"
                                           placeholder="Votre prénom" required>
                                </div>
                                <div>
                                    <label for="nom" class="block text-sm font-medium text-gray-300 mb-2">Nom</label>
                                    <input type="text" id="nom" name="nom"
                                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300"
                                           placeholder="Votre nom" required>
                                </div>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                                <input type="email" id="email" name="email"
                                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300"
                                       placeholder="votre@email.com" required>
                            </div>

                            <div>
                                <label for="sujet" class="block text-sm font-medium text-gray-300 mb-2">Sujet</label>
                                <select id="sujet" name="sujet"
                                        class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300">
                                    <option value="" disabled selected>Sélectionnez un sujet</option>
                                    <option value="commande">Question sur ma commande</option>
                                    <option value="produit">Information produit</option>
                                    <option value="livraison">Problème de livraison</option>
                                    <option value="retour">Retour & Remboursement</option>
                                    <option value="partenariat">Partenariat</option>
                                    <option value="autre">Autre</option>
                                </select>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-300 mb-2">Message</label>
                                <textarea id="message" name="message" rows="6"
                                          class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300 resize-none"
                                          placeholder="Décrivez-nous votre demande en détail..." required></textarea>
                            </div>

                            <button type="submit"
                                    class="w-full bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-bold py-4 px-6 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20 flex items-center justify-center space-x-3 group">
                                <svg class="w-6 h-6 text-white group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-lg">Envoyer le message</span>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Contact Information & FAQ -->
                <div class="space-y-8">
                    <!-- Contact Info -->
                    <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="contact-info">
                        <div class="bg-gray-800 rounded-2xl p-8 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6 flex items-center space-x-2">
                                <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Informations de contact</span>
                            </h2>

                            <div class="space-y-6">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-white mb-1">Notre adresse</h3>
                                        <p class="text-gray-400">Gare Soarano</p>
                                        <p class="text-gray-400">101, Antananarivo</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-white mb-1">Téléphone</h3>
                                        <p class="text-gray-400">+33 1 23 45 67 89</p>
                                        <p class="text-gray-400 text-sm">Lun-Ven: 9h-18h</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-white mb-1">Email</h3>
                                        <p class="text-gray-400">contact@solebrand.mg</p>
                                        <p class="text-gray-400 text-sm">Réponse sous 24h</p>
                                    </div>
                                </div>

                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-violet-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-white mb-1">Horaires</h3>
                                        <p class="text-gray-400">Lundi - Vendredi: 9h00 - 18h00</p>
                                        <p class="text-gray-400">Samedi: 10h00 - 17h00</p>
                                        <p class="text-gray-400">Dimanche: Fermé</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Section -->
                    <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="faq-section">
                        <div class="bg-gray-800 rounded-2xl p-8 shadow-2xl">
                            <h2 class="text-2xl font-bold text-white mb-6 flex items-center space-x-2">
                                <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Questions fréquentes</span>
                            </h2>

                            <div class="space-y-4" x-data="{ openFaq: null }">
                                <!-- FAQ Item 1 -->
                                <div class="border border-gray-700 rounded-lg overflow-hidden">
                                    <button @click="openFaq = openFaq === 1 ? null : 1"
                                            class="w-full flex justify-between items-center p-4 text-left bg-gray-750 hover:bg-gray-700 transition-colors duration-300">
                                        <span class="font-semibold text-white">Quels sont les délais de livraison ?</span>
                                        <svg class="w-5 h-5 text-violet-400 transform transition-transform duration-300"
                                             :class="{ 'rotate-180': openFaq === 1 }"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="openFaq === 1" x-collapse class="p-4 bg-gray-750 border-t border-gray-700">
                                        <p class="text-gray-300">
                                            Les délais de livraison varient entre 2 à 5 jours ouvrés à Tana métropolitaine,
                                            et 5 à 10 jours pour l'international. Vous recevrez un email de confirmation avec
                                            votre numéro de suivi dès l'expédition de votre commande.
                                        </p>
                                    </div>
                                </div>

                                <!-- FAQ Item 2 -->
                                <div class="border border-gray-700 rounded-lg overflow-hidden">
                                    <button @click="openFaq = openFaq === 2 ? null : 2"
                                            class="w-full flex justify-between items-center p-4 text-left bg-gray-750 hover:bg-gray-700 transition-colors duration-300">
                                        <span class="font-semibold text-white">Comment retourner un produit ?</span>
                                        <svg class="w-5 h-5 text-violet-400 transform transition-transform duration-300"
                                             :class="{ 'rotate-180': openFaq === 2 }"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="openFaq === 2" x-collapse class="p-4 bg-gray-750 border-t border-gray-700">
                                        <p class="text-gray-300">
                                            Vous avez 30 jours pour retourner votre produit. Connectez-vous à votre compte,
                                            allez dans "Mes commandes" et suivez la procédure de retour. Une fois le retour
                                            validé, le remboursement est effectué sous 5 jours ouvrés.
                                        </p>
                                    </div>
                                </div>

                                <!-- FAQ Item 3 -->
                                <div class="border border-gray-700 rounded-lg overflow-hidden">
                                    <button @click="openFaq = openFaq === 3 ? null : 3"
                                            class="w-full flex justify-between items-center p-4 text-left bg-gray-750 hover:bg-gray-700 transition-colors duration-300">
                                        <span class="font-semibold text-white">Comment vérifier l'authenticité des produits ?</span>
                                        <svg class="w-5 h-5 text-violet-400 transform transition-transform duration-300"
                                             :class="{ 'rotate-180': openFaq === 3 }"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    <div x-show="openFaq === 3" x-collapse class="p-4 bg-gray-750 border-t border-gray-700">
                                        <p class="text-gray-300">
                                            Tous nos produits sont authentifiés par notre équipe d'experts avant l'expédition.
                                            Vous recevrez un certificat d'authenticité avec chaque commande. En cas de doute,
                                            vous pouvez scanner le code QR unique inclus avec votre produit.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media & Newsletter -->
            <div class="grid md:grid-cols-2 gap-8 mt-12">
                <!-- Social Media -->
                <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="social-section">
                    <div class="bg-gray-800 rounded-2xl p-8 shadow-2xl">
                        <h2 class="text-2xl font-bold text-white mb-6">Suivez-nous</h2>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 bg-gray-700 rounded-xl flex items-center justify-center text-gray-300 hover:bg-violet-600 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-12 h-12 bg-gray-700 rounded-xl flex items-center justify-center text-gray-300 hover:bg-violet-600 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.042-3.441.219-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.017z"/>
                                </svg>
                            </a>
                            <a href="#" class="w-12 h-12 bg-gray-700 rounded-xl flex items-center justify-center text-gray-300 hover:bg-violet-600 hover:text-white transition-all duration-300 transform hover:scale-110">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="opacity-0 transform translate-y-6 transition-all duration-800 ease-out" id="newsletter-section">
                    <div class="bg-gray-800 rounded-2xl p-8 shadow-2xl">
                        <h2 class="text-2xl font-bold text-white mb-2">Newsletter</h2>
                        <p class="text-gray-400 mb-4">Recevez les dernières nouveautés et offres exclusives</p>
                        <form class="flex space-x-3">
                            <input type="email" placeholder="Votre email"
                                   class="flex-1 bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition-colors duration-300">
                            <button type="submit"
                                    class="bg-violet-600 hover:bg-violet-700 text-white px-6 py-3 rounded-lg transition-all duration-300 transform hover:scale-105">
                                S'abonner
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript pour les animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée séquentielle
            const sections = [
                'contact-hero',
                'contact-form',
                'contact-info',
                'faq-section',
                'social-section',
                'newsletter-section'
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

            // Gestion du formulaire
            const contactForm = document.querySelector('form');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    // Simulation d'envoi
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;

                    submitBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Envoi en cours...
                    `;
                    submitBtn.disabled = true;

                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        alert('Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.');
                        contactForm.reset();
                    }, 2000);
                });
            }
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

        /* Styles pour les inputs */
        input:focus, select:focus, textarea:focus {
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
        }

        /* Animation pour les icônes sociales */
        .hover\:scale-110:hover {
            transform: scale(1.1);
        }
    </style>
</x-app-layout>
