<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Meta tags obligatoires pour le responsive et l'encodage -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon-pp - Boutique en ligne</title>
    
    <!-- CDN Tailwind CSS : Framework CSS pour le style rapide sans fichier css -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- CDN Font Awesome : Pour les icônes panier, réseaux sociaux, etc -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles personnalisés pour garder ton dégradé violet -->
    <style>
        /* Classe pour le fond dégradé violet que t'aimes */
        .gradient-bg {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
        }
        /* Classe pour le texte en dégradé violet */
        .gradient-text {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- ===================== NAVBAR ===================== -->
    <!-- Barre de navigation fixe en haut du site -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                <!-- Logo du site -->
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold gradient-text">Mon-pp</a>
                </div>

                <!-- Menu principal - caché sur mobile, visible sur desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-indigo-600 font-medium">Accueil</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 font-medium">Boutique</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 font-medium">Catégories</a>
                    <a href="/inscrits" class="text-gray-700 hover:text-indigo-600 font-medium">Clients</a>
                </div>

                <!-- Zone des boutons à droite : Panier + Connexion + Inscription -->
                <div class="flex items-center space-x-4">
                    <!-- Icône panier -->
                    <a href="#" class="text-gray-700 hover:text-indigo-600">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </a>
                    
                    <!-- Bouton SE CONNECTER : bordure violette, fond transparent -->
                    <a href="/login" class="text-indigo-600 px-5 py-2 rounded-lg font-semibold border-2 border-indigo-600 hover:bg-indigo-50 transition">
                        Se connecter
                    </a>
                    
                    <!-- Bouton S'INSCRIRE : fond dégradé violet pour ressortir -->
                    <a href="/inscription" class="gradient-bg text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90 transition">
                        S'inscrire
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===================== HERO SECTION ===================== -->
    <!-- Grande bannière d'accueil avec le dégradé violet -->
    <section class="gradient-bg text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                
                <!-- Texte de gauche : Titre + description + boutons -->
                <div>
                    <h1 class="text-5xl font-extrabold mb-6">Bienvenue Dans E-commerce</h1>
                    <p class="text-xl mb-8 opacity-90">
                        Retrouvez vos produits ici. <br>
                        Bonne qualité à des prix abordables pour tous.
                    </p>
                    <!-- Les 2 boutons d'action principaux -->
                    <div class="flex space-x-4">
                        <a href="#" class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                            Voir la boutique
                        </a>
                        <a href="/inscription" class="border-2 border-white text-white px-8 py-3 rounded-lg font-bold hover:bg-white hover:text-indigo-600 transition">
                            S'inscrire
                        </a>
                    </div>
                </div>
                
                <!-- Image/illustration de droite - cachée sur mobile -->
                <div class="hidden md:block">
                    <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-8 text-center">
                        <i class="fas fa-shopping-bag text-9xl opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== SECTION CATÉGORIES ===================== -->
    <!-- 4 cartes pour les catégories de produits -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Nos Catégories</h2>
        
        <!-- Grille responsive : 2 colonnes mobile, 4 colonnes desktop -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            
            <!-- Carte Catégorie 1 : Vêtements -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition text-center cursor-pointer">
                <div class="gradient-bg w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-tshirt text-white text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Vêtements</h3>
            </div>
            
            <!-- Carte Catégorie 2 : Électronique -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition text-center cursor-pointer">
                <div class="gradient-bg w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-mobile-alt text-white text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Électronique</h3>
            </div>
            
            <!-- Carte Catégorie 3 : Maison -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition text-center cursor-pointer">
                <div class="gradient-bg w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-home text-white text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Maison</h3>
            </div>
            
            <!-- Carte Catégorie 4 : Beauté -->
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-xl transition text-center cursor-pointer">
                <div class="gradient-bg w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <i class="fas fa-heart text-white text-2xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800">Beauté</h3>
            </div>
        </div>
    </section>

    <!-- ===================== SECTION PRODUITS PHARES ===================== -->
    <!-- Grille de 4 produits mis en avant -->
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Produits Phares</h2>
            
            <!-- Grille responsive : 1 col mobile, 2 col tablette, 4 col desktop -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <!-- Produit 1 -->
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow-md hover:shadow-xl transition">
                    <!-- Image du produit : pour l'instant un bloc violet -->
                    <div class="h-56 gradient-bg"></div>
                    <!-- Infos produit -->
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Chaussures Sport</h3>
                        <p class="text-gray-600 text-sm mb-4">Confort et style pour le sport</p>
                        <!-- Prix + bouton ajouter au panier -->
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold gradient-text">15 000 FCFA</span>
                            <button class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Produit 2 -->
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow-md hover:shadow-xl transition">
                    <div class="h-56 gradient-bg"></div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Montre Connectée</h3>
                        <p class="text-gray-600 text-sm mb-4">Restez connecté partout</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold gradient-text">25 000 FCFA</span>
                            <button class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Produit 3 -->
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow-md hover:shadow-xl transition">
                    <div class="h-56 gradient-bg"></div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Sac à Dos</h3>
                        <p class="text-gray-600 text-sm mb-4">Pratique et tendance</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold gradient-text">8 500 FCFA</span>
                            <button class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Produit 4 -->
                <div class="bg-gray-50 rounded-xl overflow-hidden shadow-md hover:shadow-xl transition">
                    <div class="h-56 gradient-bg"></div>
                    <div class="p-5">
                        <h3 class="font-bold text-lg mb-2 text-gray-800">Écouteurs Bluetooth</h3>
                        <p class="text-gray-600 text-sm mb-4">Son haute qualité</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold gradient-text">12 000 FCFA</span>
                            <button class="gradient-bg text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== FOOTER ===================== -->
    <!-- Pied de page avec 4 colonnes d'infos -->
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                <!-- Colonne 1 : Logo + description -->
                <div>
                    <h3 class="text-xl font-bold gradient-text mb-4">Mon-pp</h3>
                    <p class="text-sm">Votre boutique en ligne de confiance au Cameroun.</p>
                </div>
                
                <!-- Colonne 2 : Liens rapides -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Liens rapides</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/" class="hover:text-indigo-400 transition">Accueil</a></li>
                        <li><a href="#" class="hover:text-indigo-400 transition">Boutique</a></li>
                        <li><a href="/inscription" class="hover:text-indigo-400 transition">S'inscrire</a></li>
                    </ul>
                </div>
                
                <!-- Colonne 3 : Contact -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm">
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Douala, Cameroun</li>
                        <li><i class="fas fa-phone mr-2"></i> +237 XXX XXX XXX</li>
                        <li><i class="fas fa-envelope mr-2"></i> contact@mon-pp.com</li>
                    </ul>
                </div>
                
                <!-- Colonne 4 : Réseaux sociaux -->
                <div>
                    <h4 class="font-semibold text-white mb-4">Suivez-nous</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="hover:text-indigo-400 transition"><i class="fab fa-facebook text-2xl"></i></a>
                        <a href="#" class="hover:text-indigo-400 transition"><i class="fab fa-instagram text-2xl"></i></a>
                        <a href="#" class="hover:text-indigo-400 transition"><i class="fab fa-whatsapp text-2xl"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Copyright en bas -->
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; 2026 Mon-pp. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

</body>
</html>