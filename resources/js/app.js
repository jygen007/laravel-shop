import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    const footer = document.getElementById("footer");

    if (footer) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        // Quand visible → animation d'apparition
                        footer.classList.remove("opacity-0", "translate-y-10");
                        footer.classList.add("opacity-100", "translate-y-0");
                    } else {
                        // Quand on ressort du viewport → réinitialise l'état
                        footer.classList.remove("opacity-100", "translate-y-0");
                        footer.classList.add("opacity-0", "translate-y-10");
                    }
                });
            },
            { threshold: 0.3 } // déclenche quand 20% du footer est visible
        );

        observer.observe(footer);
    }
});

document.addEventListener("DOMContentLoaded", () => {
    // Variables globales
    let ticking = false;
    let productsAnimated = false;
    let secondProductsAnimated = false;
    let newsAnimated = false;
    let featuresAnimated = false;

    // === CONFIGURATION DES SECTIONS ===
    const sections = {
        // Hero Section
        hero: {
            element: document.getElementById("hero"),
            bg: document.getElementById("hero-bg"),
            content: document.getElementById("hero-content"),
            title: document.querySelector("#hero-content h1"),
            text: document.querySelector("#hero-content p"),
            button: document.querySelector("#hero-content a")
        },

        // Première section Products
        products: {
            element: document.querySelector('.bg-gray-800'),
            title: document.querySelector('.bg-gray-800 h2'),
            subtitle: document.querySelector('.bg-gray-800 p'),
            cards: document.querySelectorAll('.product-card')
        },

        // Deuxième section Products
        secondProducts: {
            element: document.querySelector('.second-products-section'),
            title: document.querySelector('.second-products-section h2'),
            subtitle: document.querySelector('.second-products-section p'),
            cards: document.querySelectorAll('.second-products-section .product-card')
        },

        // News Section
        news: {
            element: document.querySelector('.bg-gray-900'),
            title: document.querySelector('.bg-gray-900 h2'),
            content: document.querySelector('.bg-gray-900 .max-w-6xl')
        },

        // Features Section
        features: {
            element: document.querySelector('.features-section'),
            title: document.querySelector('.features-section h2'),
            subtitle: document.querySelector('.features-section p'),
            cards: document.querySelectorAll('.features-section .feature-card')
        }
    };

    // === INITIALISATION HERO OBSERVER ===
    if (sections.hero.element) {
        const heroObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        sections.hero.element.classList.remove("opacity-0", "translate-y-10");
                        sections.hero.element.classList.add("opacity-100", "translate-y-0");

                        // Animation séquentielle du contenu hero
                        setTimeout(() => {
                            if (sections.hero.title) sections.hero.title.classList.add("animate-slide-up");
                        }, 200);
                        setTimeout(() => {
                            if (sections.hero.text) sections.hero.text.classList.add("animate-slide-up");
                        }, 400);
                        setTimeout(() => {
                            if (sections.hero.button) sections.hero.button.classList.add("animate-slide-up");
                        }, 600);
                    }
                });
            },
            { threshold: 0.1 }
        );
        heroObserver.observe(sections.hero.element);
    }

    // === FONCTIONS D'ANIMATION ===

    // Animation des premiers produits
    const animateProducts = () => {
        if (!sections.products.element || !sections.products.cards.length) return;

        const sectionTop = sections.products.element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        if (sectionTop < windowHeight * 0.8 && !productsAnimated) {
            if (sections.products.title) {
                sections.products.title.classList.remove("opacity-0", "translate-y-6");
                sections.products.title.classList.add("opacity-100", "translate-y-0");
            }

            if (sections.products.subtitle) {
                setTimeout(() => {
                    sections.products.subtitle.classList.remove("opacity-0", "translate-y-6");
                    sections.products.subtitle.classList.add("opacity-100", "translate-y-0");
                }, 300);
            }

            sections.products.cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.remove("opacity-0", "translate-y-10");
                    card.classList.add("opacity-100", "translate-y-0");
                }, 500 + (index * 200));
            });

            productsAnimated = true;
        }

        if (sectionTop > windowHeight && productsAnimated) {
            if (sections.products.title) {
                sections.products.title.classList.add("opacity-0", "translate-y-6");
                sections.products.title.classList.remove("opacity-100", "translate-y-0");
            }

            if (sections.products.subtitle) {
                sections.products.subtitle.classList.add("opacity-0", "translate-y-6");
                sections.products.subtitle.classList.remove("opacity-100", "translate-y-0");
            }

            sections.products.cards.forEach((card) => {
                card.classList.add("opacity-0", "translate-y-10");
                card.classList.remove("opacity-100", "translate-y-0");
            });

            productsAnimated = false;
        }
    };

    // Animation de la deuxième section produits
    const animateSecondProducts = () => {
        if (!sections.secondProducts.element || !sections.secondProducts.cards.length) return;

        const sectionTop = sections.secondProducts.element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        if (sectionTop < windowHeight * 0.8 && !secondProductsAnimated) {
            if (sections.secondProducts.title) {
                sections.secondProducts.title.classList.remove("opacity-0", "translate-y-6");
                sections.secondProducts.title.classList.add("opacity-100", "translate-y-0");
            }

            if (sections.secondProducts.subtitle) {
                setTimeout(() => {
                    sections.secondProducts.subtitle.classList.remove("opacity-0", "translate-y-6");
                    sections.secondProducts.subtitle.classList.add("opacity-100", "translate-y-0");
                }, 300);
            }

            sections.secondProducts.cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.remove("opacity-0", "translate-y-10");
                    card.classList.add("opacity-100", "translate-y-0");
                }, 500 + (index * 200));
            });

            secondProductsAnimated = true;
        }

        if (sectionTop > windowHeight && secondProductsAnimated) {
            if (sections.secondProducts.title) {
                sections.secondProducts.title.classList.add("opacity-0", "translate-y-6");
                sections.secondProducts.title.classList.remove("opacity-100", "translate-y-0");
            }

            if (sections.secondProducts.subtitle) {
                sections.secondProducts.subtitle.classList.add("opacity-0", "translate-y-6");
                sections.secondProducts.subtitle.classList.remove("opacity-100", "translate-y-0");
            }

            sections.secondProducts.cards.forEach((card) => {
                card.classList.add("opacity-0", "translate-y-10");
                card.classList.remove("opacity-100", "translate-y-0");
            });

            secondProductsAnimated = false;
        }
    };

    // Animation de la section nouveautés
    const animateNews = () => {
        if (!sections.news.element) return;

        const sectionTop = sections.news.element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        if (sectionTop < windowHeight * 0.7 && !newsAnimated) {
            if (sections.news.title) {
                sections.news.title.classList.remove("opacity-0", "-translate-x-10");
                sections.news.title.classList.add("opacity-100", "translate-x-0");
            }

            setTimeout(() => {
                if (sections.news.content) {
                    sections.news.content.classList.remove("opacity-0", "-translate-x-10");
                    sections.news.content.classList.add("opacity-100", "translate-x-0");
                }
            }, 400);

            newsAnimated = true;
        }

        if (sectionTop > windowHeight && newsAnimated) {
            if (sections.news.title) {
                sections.news.title.classList.add("opacity-0", "-translate-x-10");
                sections.news.title.classList.remove("opacity-100", "translate-x-0");
            }

            if (sections.news.content) {
                sections.news.content.classList.add("opacity-0", "-translate-x-10");
                sections.news.content.classList.remove("opacity-100", "translate-x-0");
            }

            newsAnimated = false;
        }
    };

    // Animation de la section features
    const animateFeatures = () => {
        if (!sections.features.element || !sections.features.cards.length) return;

        const sectionTop = sections.features.element.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;

        if (sectionTop < windowHeight * 0.7 && !featuresAnimated) {
            if (sections.features.title) {
                sections.features.title.classList.remove("opacity-0", "translate-y-6");
                sections.features.title.classList.add("opacity-100", "translate-y-0");
            }

            if (sections.features.subtitle) {
                setTimeout(() => {
                    sections.features.subtitle.classList.remove("opacity-0", "translate-y-6");
                    sections.features.subtitle.classList.add("opacity-100", "translate-y-0");
                }, 300);
            }

            sections.features.cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.remove("opacity-0");
                    if (index % 2 === 0) {
                        card.classList.remove("-translate-x-10");
                    } else {
                        card.classList.remove("translate-x-10");
                    }
                    card.classList.add("opacity-100", "translate-x-0");
                }, 500 + (index * 400));
            });

            featuresAnimated = true;
        }

        if (sectionTop > windowHeight && featuresAnimated) {
            if (sections.features.title) {
                sections.features.title.classList.add("opacity-0", "translate-y-6");
                sections.features.title.classList.remove("opacity-100", "translate-y-0");
            }

            if (sections.features.subtitle) {
                sections.features.subtitle.classList.add("opacity-0", "translate-y-6");
                sections.features.subtitle.classList.remove("opacity-100", "translate-y-0");
            }

            sections.features.cards.forEach((card, index) => {
                card.classList.add("opacity-0");
                card.classList.remove("opacity-100", "translate-x-0");
                if (index % 2 === 0) {
                    card.classList.add("-translate-x-10");
                } else {
                    card.classList.add("translate-x-10");
                }
            });

            featuresAnimated = false;
        }
    };

    // === EFFET PARALLAXE PRINCIPAL ===
    const updateParallax = () => {
        const scrolled = window.pageYOffset;

        // Effets parallaxe sur le hero
        if (sections.hero.element) {
            const heroHeight = sections.hero.element.offsetHeight;
            const scrollProgress = Math.min(scrolled / heroHeight, 1);

            // Effets sur le background
            const bgY = scrolled * -0.6;
            const bgScale = 1 + (scrollProgress * 0.1);
            if (sections.hero.bg) {
                sections.hero.bg.style.transform = `translateY(${bgY}px) scale(${bgScale})`;
                sections.hero.bg.style.opacity = `${1 - (scrollProgress * 0.3)}`;
            }

            // Effets sur le contenu
            const contentY = scrolled * -0.3;
            const contentScale = 1 - (scrollProgress * 0.05);
            if (sections.hero.content) {
                sections.hero.content.style.transform = `translateY(${contentY}px) scale(${contentScale})`;
                sections.hero.content.style.opacity = `${1 - (scrollProgress * 0.8)}`;
            }

            // Effets individuels sur les enfants
            const titleProgress = Math.max(0, 1 - (scrollProgress * 2));
            const textProgress = Math.max(0, 1 - (scrollProgress * 2.5));
            const buttonProgress = Math.max(0, 1 - (scrollProgress * 3));

            if (sections.hero.title) {
                sections.hero.title.style.transform = `translateY(${contentY * 0.7}px) scale(${1 - (scrollProgress * 0.02)})`;
                sections.hero.title.style.opacity = titleProgress;
            }

            if (sections.hero.text) {
                sections.hero.text.style.transform = `translateY(${contentY * 0.5}px) scale(${1 - (scrollProgress * 0.01)})`;
                sections.hero.text.style.opacity = textProgress;
            }

            if (sections.hero.button) {
                sections.hero.button.style.transform = `translateY(${contentY * 0.3}px) scale(${1 - (scrollProgress * 0.005)})`;
                sections.hero.button.style.opacity = buttonProgress;
            }

            // Réduction de hauteur avec effet de compression
            sections.hero.element.style.marginBottom = `${-scrolled * 0.4}px`;
            sections.hero.element.style.paddingBottom = `${Math.max(0, 100 - (scrollProgress * 50))}px`;
        }

        // Animation de toutes les sections
        animateProducts();
        animateSecondProducts();
        animateNews();
        animateFeatures();

        ticking = false;
    };

    // === GESTIONNAIRE DE SCROLL OPTIMISÉ ===
    const onScroll = () => {
        if (!ticking) {
            requestAnimationFrame(updateParallax);
            ticking = true;
        }
    };

    // === ÉCOUTEURS D'ÉVÉNEMENTS ===
    window.addEventListener('scroll', onScroll, { passive: true });

    // Réinitialisation au redimensionnement
    window.addEventListener('resize', () => {
        productsAnimated = false;
        secondProductsAnimated = false;
        newsAnimated = false;
        featuresAnimated = false;
    });

    // === INITIALISATION ===
    updateParallax();
});

