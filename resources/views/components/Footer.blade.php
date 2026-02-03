<footer id="footer" class="w-full bg-black text-gray-300 px-6 py-12 opacity-0 translate-y-10 transition-all duration-700 ease-out">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 animate-footer">

        <!-- Logo animé -->
        <div class="text-center md:text-left animate-fade-up">
            <h2 class="text-2xl font-bold text-white mb-4 flex items-center justify-center md:justify-start space-x-2">
                <!-- Logo image -->
                <img src="{{ asset('images/logo.png') }}" alt="SoleBrand Logo" class="h-20 w-20 rounded-full animate-bounce-slow">
                <span>Sole<span class="text-violet-500">Brand</span></span>
            </h2>
            <p class="text-gray-400">
                Les sneakers qui définissent ton style.
                Modernes, élégantes et toujours tendance.
            </p>
        </div>

        <!-- Navigation -->
        <div class="text-center animate-fade-up delay-200">
            <h3 class="text-lg font-semibold text-violet-400 mb-4">Navigation</h3>
            <ul class="space-y-2">
                <li><a href="{{ route('accueil') }}" class="link-underline hover:text-violet-500 transition">Accueil</a></li>
                <li><a href="{{ route('produit') }}" class="link-underline hover:text-violet-500 transition">Produits</a></li>
                <li><a href="{{ route('about') }}" class="link-underline hover:text-violet-500 transition">À propos</a></li>
                <li><a href="{{ route('contact') }}" class="link-underline hover:text-violet-500 transition">Contact</a></li>
            </ul>
        </div>

        <!-- Contact + Réseaux -->
        <div class="text-center md:text-right animate-fade-up delay-400">
            <h3 class="text-lg font-semibold text-violet-400 mb-4">Contact</h3>
            <p>Email : <a href="mailto:info@solebrand.com" class="hover:text-violet-500 transition">info@solebrand.com</a></p>
            <p>Tél : <span class="hover:text-violet-500 transition">+261 34 00 000 00</span></p>
        </div>
    </div>

    <!-- Ligne de séparation -->
    <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-500 text-sm animate-fade-up delay-600">
        © 2025 SoleBrand. Tous droits réservés.
    </div>
</footer>
