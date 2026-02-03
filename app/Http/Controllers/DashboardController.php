<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Récupérer les commandes de l'utilisateur avec les produits
        $commandes = Commande::with('produits')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculer les statistiques
        $stats = [
            'total_commandes' => $commandes->count(),
            'commandes_en_cours' => $commandes->where('status', 'en_cours')->count(),
            'commandes_livrees' => $commandes->where('status', 'livree')->count(),
            'commandes_attente' => Commande::where('user_id', auth()->id())->where('status', 'en attente')->count(),
            'total_depense' => $commandes->sum('prix_total'),
        ];

        // Dernières commandes (5 max)
        $dernieres_commandes = $commandes->take(5);

        // Produits récemment consultés (vous pouvez adapter cette logique)
        $produits_suggestions = Produit::inRandomOrder()->limit(4)->get();

        return view('dashboard', compact(
            'user',
            'commandes',
            'stats',
            'dernieres_commandes',
            'produits_suggestions'
        ));
    }

    public function annulerCommande(Commande $commande)
    {
        // Vérifier que la commande appartient bien à l'utilisateur connecté
        if ($commande->user_id !== Auth::id()) {
            return redirect()->route('dashboard')->with('error', 'Commande non trouvée.');
        }

        // Vérifier que la commande peut être annulée (seulement si en cours)
        if ($commande->status == 'en_cours') {
            return redirect()->route('dashboard')->with('error', 'Cette commande ne peut pas être annulée.');
        }

        // Mettre à jour le statut
        $commande->update(['status' => 'annulee']);

        return redirect()->route('dashboard')->with('success', 'Commande annulée avec succès.');
    }

    public function telechargerFacture(Commande $commande)
    {
        // Vérifier que la commande appartient bien à l'utilisateur connecté
        if ($commande->user_id !== Auth::id()) {
            return redirect()->route('dashboard')->with('error', 'Commande non trouvée.');
        }

        // Simulation de génération de facture
        // Dans un vrai projet, vous généreriez un PDF ici
        return response()->streamDownload(function () use ($commande) {
            echo "FACTURE SoleBrand\n";
            echo "================\n\n";
            echo "Commande #" . $commande->id . "\n";
            echo "Date: " . $commande->created_at->format('d/m/Y') . "\n";
            echo "Client: " . Auth::user()->name . "\n";
            echo "Produit: " . $commande->produit->nom . "\n";
            echo "Quantité: " . $commande->quantite . "\n";
            echo "Prix unitaire: " . number_format($commande->produit->prix, 0, ',', ' ') . " Ar\n";
            echo "Total: " . number_format($commande->prix_total, 0, ',', ' ') . " Ar\n";
            echo "Status: " . ucfirst($commande->status) . "\n";
        }, 'facture-commande-' . $commande->id . '.txt');
    }
}
