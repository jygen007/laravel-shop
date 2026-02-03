<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Marque;
use App\Models\Commande;
use App\Models\Stock;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardsController extends Controller
{
    public function index()
    {
        try {
            // Statistiques principales avec gestion des erreurs
            $stats = [
                'total_produits' => Produit::count(),
                'total_categories' => Categorie::count(),
                'total_marques' => Marque::count(),
                'total_commandes' => Commande::count(),
                'total_clients' => User::count(),
                'produits_sans_stock' => Produit::whereDoesntHave('stock')->count(),
                'stock_faible' => Stock::where('quantite', '<', 10)->where('quantite', '>', 0)->count(),
                'stock_epuise' => Stock::where('quantite', 0)->count(),
                'revenu_total' => 0, // Initialisé à 0 par défaut
            ];

            // Revenu total (somme des commandes payées) avec vérification
            $revenu = Commande::where('status', 'payée')->sum('total');
            $stats['revenu_total'] = $revenu ?: 0;

            // Commandes par statut avec gestion des cas vides
            $commandes_par_statut = Commande::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get()
                ->keyBy('status');

            // Initialiser tous les statuts à 0
            $stats['commandes_en_attente'] = 0;
            $stats['commandes_payees'] = 0;
            $stats['commandes_livrees'] = 0;
            $stats['commandes_annulees'] = 0;

            // Mettre à jour seulement les statuts qui existent
            foreach (['en_attente', 'payée', 'livrée', 'annulée'] as $status) {
                $key = 'commandes_' . str_replace('ée', 'ee', str_replace('é', 'e', $status));
                if (isset($commandes_par_statut[$status])) {
                    $stats[$key] = $commandes_par_statut[$status]->count;
                }
            }

            // Produits les plus vendus avec gestion des relations
            $produits_populaires = DB::table('commande_produit')
                ->join('produits', 'commande_produit.produit_id', '=', 'produits.id')
                ->select('produits.nom', 'produits.id', DB::raw('SUM(commande_produit.quantite) as total_vendu'))
                ->groupBy('produits.id', 'produits.nom')
                ->orderBy('total_vendu', 'DESC')
                ->limit(5)
                ->get();

            // Commandes récentes avec relations sécurisées
            $commandes_recentes = Commande::with([
                'user' => function($query) {
                    $query->select('id', 'name', 'email'); // Sélectionner seulement les champs nécessaires
                },
                'produits' => function($query) {
                    $query->select('produits.id', 'nom'); // Sélectionner seulement les champs nécessaires
                }
            ])
            ->latest()
            ->limit(5)
            ->get();

            // Alertes de stock avec relation sécurisée
            $alertes_stock = Stock::with([
                'produit' => function($query) {
                    $query->select('id', 'nom'); // Sélectionner seulement les champs nécessaires
                }
            ])
            ->where('quantite', '<', 10)
            ->orderBy('quantite', 'ASC')
            ->limit(5)
            ->get();

            return view('admin.dashboard.index', compact(
                'stats',
                'produits_populaires',
                'commandes_recentes',
                'alertes_stock'
            ));

        } catch (\Exception $e) {
            // En cas d'erreur, retourner des données vides mais fonctionnelles
            logger()->error('Erreur DashboardController: ' . $e->getMessage());

            $stats = [
                'total_produits' => 0,
                'total_categories' => 0,
                'total_marques' => 0,
                'total_commandes' => 0,
                'total_clients' => 0,
                'produits_sans_stock' => 0,
                'stock_faible' => 0,
                'stock_epuise' => 0,
                'revenu_total' => 0,
                'commandes_en_attente' => 0,
                'commandes_payees' => 0,
                'commandes_livrees' => 0,
                'commandes_annulees' => 0,
            ];

            return view('admin.dashboard.index', [
                'stats' => $stats,
                'produits_populaires' => collect(),
                'commandes_recentes' => collect(),
                'alertes_stock' => collect()
            ]);
        }
    }
}
