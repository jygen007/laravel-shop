<x-app-layout>
    <div id="hero"
        class="relative w-full h-screen overflow-hidden flex items-center justify-center px-6 opacity-0 translate-y-10 transition-all duration-1000 ease-out">
        <div id="hero-bg"
            class="absolute inset-0 z-0 bg-cover bg-center bg-no-repeat transform scale-105 transition-transform duration-100 ease-out"
            style="background-image:url('{{ asset('images/background.png') }}');"></div>

        <div id="hero-content"
            class="w-full max-w-4xl text-center text-white relative z-10 transform transition-transform duration-300 ease-out">
            <h1
                class="text-4xl md:text-6xl font-bold mb-6 leading-tight opacity-0 transform translate-y-8 transition-all duration-700 ease-out">
                Trouve ta paire parfaite.
                <span class="text-violet-500 block mt-2">Exprime ton style.</span>
            </h1>
            <p
                class="text-lg md:text-xl mb-8 text-white opacity-0 transform translate-y-8 transition-all duration-700 ease-out delay-200">
                Découvre les dernières sneakers et baskets tendance. Commande en quelques clics, stock en temps réel.
            </p>
            <a href="{{ route('produit') }}"
                class="inline-block bg-violet-600 hover:bg-violet-700 text-white font-semibold py-3 px-6 rounded-lg transition-all duration-700 ease-out transform translate-y-8 opacity-0 hover:scale-105 delay-400">
                Explorer les modèles
            </a>
        </div>
    </div>

    <div class="relative z-10 bg-gray-800 transition-all duration-1000 ease-out py-16">

        <div class="container mx-auto px-6">
            <h2
                class="text-3xl md:text-4xl font-bold text-center text-white mb-4 opacity-0 transform translate-y-6 transition-all duration-800 ease-out">
                Nos top produits
            </h2>
            <p
                class="text-gray-400 text-center mb-12 max-w-2xl mx-auto opacity-0 transform translate-y-6 transition-all duration-800 ease-out delay-200">
                Découvrez notre sélection exclusive de sneakers tendance
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">

                @foreach($produits as $index => $produit)
                <!-- Carte -->
                <div
                    class="product-card opacity-0 transform translate-y-10 transition-all duration-700 ease-out delay-150">
                    <div
                        class="bg-gray-700 rounded-2xl overflow-hidden shadow-2xl hover:shadow-violet-500/20 transition-all duration-500 ease-out group hover:transform hover:-translate-y-2">
                        <div class="h-48 bg-gradient-to-br from-purple-600 to-indigo-800 relative overflow-hidden">
                            <div
                                class="flex items-center justify-center absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-500">
                                <img src={{ $produit->image }} alt="image">
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <span
                                    class="bg-violet-500 text-white text-sm font-semibold px-3 py-1 rounded-full">Populaire</span>
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2">{{ $produit->nom }}</h3>
                            <p class="text-gray-400 text-sm mb-4">Édition limitée - Couleur exclusive</p>
                            <p class="text-gray-400 text-sm mb-4 h-10">{{ $produit->description }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-violet-400">{{ $produit->prix }} Ar</span>
                                <a href="{{ route('produit.show', $produit->id) }}"
                                    class="bg-violet-600 hover:bg-violet-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform group-hover:scale-105">
                                    Voir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="flex justify-center items-center flex-col gap-10 bg-gray-900 py-20 px-6 overflow-hidden">
        <h2
            class="text-violet-500 text-3xl md:text-4xl font-bold py-4 opacity-0 transform -translate-x-10 transition-all duration-800 ease-out">
            Nouveautés</h2>

        <div
            class="max-w-6xl w-full flex flex-col lg:flex-row justify-center items-center gap-8 lg:gap-12 opacity-0 transform -translate-x-10 transition-all duration-800 ease-out delay-300">
            <!-- Image container -->
            <div class="w-full lg:w-1/2 transform transition-all duration-700 ease-out hover:scale-105">
                <div class="relative overflow-hidden rounded-2xl shadow-2xl group">
                    <img src="/images/test.jpg" alt="Nouveautés sneakers"
                        class="w-full h-auto object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-gray-900/50 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500">
                    </div>
                    <div class="absolute bottom-4 left-4">
                        <span
                            class="bg-violet-600 text-white text-sm font-semibold px-3 py-1 rounded-full">Nouveau</span>
                    </div>
                </div>
            </div>

            <!-- Content container -->
            <div class="w-full lg:w-1/2 flex justify-center items-center flex-col gap-6">
                <p class="text-gray-300 text-lg leading-relaxed text-center lg:text-left">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Eaque omnis eveniet alias, sapiente dolorum
                    iste ullam magnam, assumenda ab ipsam eligendi animi? Dolor eligendi sunt odit blanditiis suscipit
                    aut excepturi accusamus dolorem ea nemo dignissimos doloremque rem nostrum, praesentium corrupti?
                    Nisi hic maiores delectus, vitae natus aut error veritatis eos.
                </p>
                <a href="#"
                    class="bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold px-8 py-3 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20">
                    Commander
                </a>
            </div>
        </div>
    </div>

    <div class="features-section bg-gray-900 py-20 px-6 overflow-hidden">
        <div class="container mx-auto">
            <h2
                class="text-3xl md:text-4xl font-bold text-center text-violet-500 mb-4 opacity-0 transform translate-y-6 transition-all duration-800 ease-out">
                Nos Collections Exclusives
            </h2>
            <p
                class="text-gray-400 text-center mb-16 max-w-2xl mx-auto opacity-0 transform translate-y-6 transition-all duration-800 ease-out delay-200">
                Découvrez nos dernières créations et collections limitées
            </p>

            <!-- Carte 1 -->
            <div class="feature-card opacity-0 transform -translate-x-10 transition-all duration-800 ease-out mb-16">
                <div
                    class="flex flex-col lg:flex-row justify-center items-center bg-gray-800 rounded-3xl overflow-hidden shadow-2xl hover:shadow-violet-500/10 transition-all duration-500 ease-out group">
                    <div class="w-full lg:w-1/2 relative overflow-hidden">
                        <img src="/images/test.jpg" alt="Collection exclusive"
                            class="w-full h-64 lg:h-96 object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-violet-600/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span
                                class="bg-violet-600 text-white text-sm font-semibold px-3 py-1 rounded-full">Nouveau</span>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center">
                        <h3 class="text-2xl font-bold text-white mb-4">Collection Édition Limitée</h3>
                        <p class="text-gray-300 leading-relaxed mb-6">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Eaque omnis eveniet alias, sapiente
                            dolorum iste ullam magnam, assumenda ab ipsam eligendi animi? Dolor eligendi sunt odit
                            blanditiis suscipit aut excepturi accusamus.
                        </p>
                        <a href="#"
                            class="bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold px-8 py-3 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20 w-fit">
                            Commander
                        </a>
                    </div>
                </div>
            </div>

            <!-- Carte 2 -->
            <div class="feature-card opacity-0 transform translate-x-10 transition-all duration-800 ease-out mb-16">
                <div
                    class="flex flex-col lg:flex-row-reverse justify-center items-center bg-gray-800 rounded-3xl overflow-hidden shadow-2xl hover:shadow-violet-500/10 transition-all duration-500 ease-out group">
                    <div class="w-full lg:w-1/2 relative overflow-hidden">
                        <img src="/images/test.jpg" alt="Collection premium"
                            class="w-full h-64 lg:h-96 object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                        <div
                            class="absolute inset-0 bg-gradient-to-l from-purple-600/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span
                                class="bg-violet-600 text-white text-sm font-semibold px-3 py-1 rounded-full">Premium</span>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center">
                        <h3 class="text-2xl font-bold text-white mb-4">Collection Premium</h3>
                        <p class="text-gray-300 leading-relaxed mb-6">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Eaque omnis eveniet alias, sapiente
                            dolorum iste ullam magnam, assumenda ab ipsam eligendi animi? Dolor eligendi sunt odit
                            blanditiis suscipit aut excepturi accusamus.
                        </p>
                        <a href="#"
                            class="bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold px-8 py-3 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20 w-fit">
                            Commander
                        </a>
                    </div>
                </div>
            </div>

            <!-- Carte 3 -->
            <div class="feature-card opacity-0 transform -translate-x-10 transition-all duration-800 ease-out">
                <div
                    class="flex flex-col lg:flex-row justify-center items-center bg-gray-800 rounded-3xl overflow-hidden shadow-2xl hover:shadow-violet-500/10 transition-all duration-500 ease-out group">
                    <div class="w-full lg:w-1/2 relative overflow-hidden">
                        <img src="/images/test.jpg" alt="Collection sport"
                            class="w-full h-64 lg:h-96 object-cover transform group-hover:scale-110 transition-transform duration-700 ease-out">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-indigo-600/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500">
                        </div>
                        <div class="absolute top-4 left-4">
                            <span
                                class="bg-violet-600 text-white text-sm font-semibold px-3 py-1 rounded-full">Sport</span>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center">
                        <h3 class="text-2xl font-bold text-white mb-4">Collection Sport</h3>
                        <p class="text-gray-300 leading-relaxed mb-6">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Eaque omnis eveniet alias, sapiente
                            dolorum iste ullam magnam, assumenda ab ipsam eligendi animi? Dolor eligendi sunt odit
                            blanditiis suscipit aut excepturi accusamus.
                        </p>
                        <a href="#"
                            class="bg-gradient-to-r from-violet-600 to-purple-700 hover:from-violet-700 hover:to-purple-800 text-white font-semibold px-8 py-3 rounded-xl transition-all duration-500 ease-out transform hover:scale-105 hover:shadow-2xl hover:shadow-violet-500/20 w-fit">
                            Commander
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="relative z-10 bg-gray-800 transition-all duration-1000 ease-out py-16">
        <div class="container mx-auto px-6">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <!-- Carte 1 -->
                <div class="product-card opacity-0 transform translate-y-10 transition-all duration-700 ease-out">
                    <div
                        class="bg-gray-700 rounded-2xl overflow-hidden shadow-2xl hover:shadow-violet-500/20 transition-all duration-500 ease-out group hover:transform hover:-translate-y-2">
                        <div class="h-48 bg-gradient-to-br from-violet-600 to-purple-800 relative overflow-hidden">
                            <div
                                class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-500">
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <span
                                    class="bg-violet-500 text-white text-sm font-semibold px-3 py-1 rounded-full">Nouveau</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2">Adidas Sparta 12XR</h3>
                            <p class="text-gray-400 text-sm mb-4">Édition limitée - Couleur exclusive</p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-violet-400">1200$</span>
                                <a href="#"
                                    class="bg-violet-600 hover:bg-violet-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform group-hover:scale-105">
                                    Voir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carte 2 -->
                <div
                    class="product-card opacity-0 transform translate-y-10 transition-all duration-700 ease-out delay-150">
                    <div
                        class="bg-gray-700 rounded-2xl overflow-hidden shadow-2xl hover:shadow-violet-500/20 transition-all duration-500 ease-out group hover:transform hover:-translate-y-2">
                        <div class="h-48 bg-gradient-to-br from-purple-600 to-indigo-800 relative overflow-hidden">
                            <div
                                class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-500">
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <span
                                    class="bg-violet-500 text-white text-sm font-semibold px-3 py-1 rounded-full">Populaire</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2">Adidas Sparta 12XR</h3>
                            <p class="text-gray-400 text-sm mb-4">Édition limitée - Couleur exclusive</p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-violet-400">1200$</span>
                                <a href="#"
                                    class="bg-violet-600 hover:bg-violet-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform group-hover:scale-105">
                                    Voir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Carte 3 -->
                <div
                    class="product-card opacity-0 transform translate-y-10 transition-all duration-700 ease-out delay-300">
                    <div
                        class="bg-gray-700 rounded-2xl overflow-hidden shadow-2xl hover:shadow-violet-500/20 transition-all duration-500 ease-out group hover:transform hover:-translate-y-2">
                        <div class="h-48 bg-gradient-to-br from-indigo-600 to-blue-800 relative overflow-hidden">
                            <div
                                class="absolute inset-0 bg-black/20 group-hover:bg-black/10 transition-all duration-500">
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <span
                                    class="bg-violet-500 text-white text-sm font-semibold px-3 py-1 rounded-full">Exclusif</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-2">Adidas Sparta 12XR</h3>
                            <p class="text-gray-400 text-sm mb-4">Édition limitée - Couleur exclusive</p>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl font-bold text-violet-400">1200$</span>
                                <a href="#"
                                    class="bg-violet-600 hover:bg-violet-700 text-white px-4 py-2 rounded-lg transition-all duration-300 transform group-hover:scale-105">
                                    Voir
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
