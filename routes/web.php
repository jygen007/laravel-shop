<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\PanierController;
use App\Http\Controllers\FavorisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommandeController;

use App\Http\Controllers\Admin\ProduitsController;
use App\Http\Controllers\Admin\CategorieController;
use App\Http\Controllers\Admin\MarqueController;
use App\Http\Controllers\Admin\CommandesController;
use App\Http\Controllers\Admin\DashboardsController;
use App\Http\Controllers\Admin\StocksController;
use App\Http\Controllers\Admin\AuthController;

Route::get('/', [AccueilController::class, 'index'])
     ->name('accueil');

Route::get('/produit/{id}', [ProduitController::class, 'show'])
     ->name('produit.show');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');


Route::get('/produit', [ProduitController::class, 'index'])->name('produit');

Route::get('/panier', function () {
    return view('panier.index');
})->name('panier');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/produit/{id}', [ProduitController::class, 'show'])->name('produit.show');

Route::post('/favoris/ajouter/{produit}', [FavorisController::class, 'ajouter'])->name('favoris.ajouter');
require __DIR__.'/auth.php';

Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::post('/panier/ajouter/{produit}', [PanierController::class, 'ajouter'])->name('panier.ajouter');
Route::post('/panier/supprimer/{produit}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
Route::post('/panier/vider', [PanierController::class, 'vider'])->name('panier.vider');
Route::post('/panier/mettre-a-jour/{produit}', [PanierController::class, 'mettreAJour'])->name('panier.mettre-a-jour');


Route::post('/commandes/session', [CommandeController::class, 'storeFromSession'])
    ->middleware(['auth', 'verified'])
    ->name('commandes.storeFromSession');

// Dashboard client
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');
Route::delete('/commandes/{commande}/annuler', [DashboardController::class, 'annulerCommande'])->middleware(['auth', 'verified'])->name('commande.annuler');
Route::post('/commandes/{commande}/facture', [DashboardController::class, 'telechargerFacture'])->middleware(['auth', 'verified'])->name('commande.telecharger-facture');

//Commande client
Route::post('/commande/passer', [CommandeController::class, 'passerCommande'])->middleware(['auth', 'verified'])->name('commande.passer');
Route::get('/commande/{commande}', [CommandeController::class, 'show'])->middleware(['auth', 'verified'])->name('commande.show');
Route::post('/commande/{commande}/annuler', [CommandeController::class, 'annuler'])->middleware(['auth', 'verified'])->name('commande.annuler');


// Administrateur

Route::prefix('admin')->name('admin.')->group(function () {

    // Login (accessible sans auth)
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/', [AuthController::class, 'login']);

    // Routes publiques (sans authentification)
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/password/reset', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [AuthController::class, 'reset'])->name('password.update');

    // Routes protégées
    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        // Remplacez la route actuelle du dashboard par :
    Route::get('/dashboard', [DashboardsController::class, 'index'])->name('dashboard');

        // Routes pour les produits
        Route::get('/produits', [ProduitsController::class, 'index'])->name('produits.index');
        Route::get('/produits/create', [ProduitsController::class, 'create'])->name('produits.create');
        Route::post('/produits', [ProduitsController::class, 'store'])->name('produits.store');
        Route::get('/produits/{produit}/edit', [ProduitsController::class, 'edit'])->name('produits.edit');
        Route::put('/produits/{produit}', [ProduitsController::class, 'update'])->name('produits.update');
        Route::delete('/produits/{produit}', [ProduitsController::class, 'destroy'])->name('produits.destroy');

        // Routes pour les categories
        Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategorieController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
        Route::get('/categories/{categorie}/edit', [CategorieController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{categorie}', [CategorieController::class, 'destroy'])->name('categories.destroy');

        // Routes pour les marques
        Route::get('/marques', [MarqueController::class, 'index'])->name('marques.index');
        Route::get('/marques/create', [MarqueController::class, 'create'])->name('marques.create');
        Route::post('/marques', [MarqueController::class, 'store'])->name('marques.store');
        Route::get('/marques/{marque}/edit', [MarqueController::class, 'edit'])->name('marques.edit');
        Route::put('/marques/{marque}', [MarqueController::class, 'update'])->name('marques.update');
        Route::delete('/marques/{marque}', [MarqueController::class, 'destroy'])->name('marques.destroy');

        // Routes pour les commandes
        Route::get('/commandes', [CommandesController::class, 'index'])->name('commandes.index');
        Route::get('/commandes/{commande}', [CommandesController::class, 'show'])->name('commandes.show');
        Route::put('/commandes/{commande}/status', [CommandesController::class, 'updateStatus'])->name('commandes.updateStatus');

        // Routes pour les stocks
        Route::get('/stocks', [StocksController::class, 'index'])->name('stocks.index');
        Route::get('/stocks/create', [StocksController::class, 'create'])->name('stocks.create');
        Route::post('/stocks', [StocksController::class, 'store'])->name('stocks.store');
        Route::get('/stocks/{stock}/edit', [StocksController::class, 'edit'])->name('stocks.edit');
        Route::put('/stocks/{stock}', [StocksController::class, 'update'])->name('stocks.update');
        Route::delete('/stocks/{stock}', [StocksController::class, 'destroy'])->name('stocks.destroy');
    });
});

