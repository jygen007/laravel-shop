<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $commandes = $user->commandes()->with('produits')->orderBy('created_at', 'desc')->get();

        $stats = [
            'total_commandes' => $commandes->count(),
            'commandes_attente' => $commandes->where('status', 'en_attente')->count(),
            'commandes_livrees' => $commandes->where('status', 'livree')->count(),
            'total_depense' => $commandes->where('status', '!=', 'annulee')->sum('total')
        ];

        return view('dashboard', compact('commandes', 'stats'));
    }

    public function passerCommande(Request $request)
    {
        $panier = session()->get('panier', []);

        if (empty($panier)) {
            return redirect()->route('panier.index')->with('error', 'Votre panier est vide.');
        }

        // Calcul du total
        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        // Création de la commande
        $commande = Commande::create([
            'user_id' => Auth::id(),
            'date_commande' => now(),
            'status' => 'en_attente',
            'total' => $total
        ]);

        // Ajout des produits à la commande via la table pivot
        foreach ($panier as $id => $item) {
            $commande->produits()->attach($id, [
                'quantite' => $item['quantite'],
                'prix_unitaire' => $item['prix']
            ]);
        }

        // Vider le panier
        session()->forget('panier');

        return view('dashboard.commande-show', compact('commande'))
            ->with('success', 'Votre commande a été passée avec succès ! Numéro de commande: #' . $commande->id);
    }

    public function show(Commande $commande)
    {
        // Vérifier que la commande appartient à l'utilisateur connecté
        if ($commande->user_id !== Auth::id()) {
            abort(403);
        }

        $commande->load('produits');

        return view('dashboard.commande-show', compact('commande'));
    }

    public function annuler(Commande $commande)
    {
        if ($commande->user_id !== Auth::id()) {
            abort(403);
        }

        // Seules les commandes en attente peuvent être annulées
        if ($commande->status !== 'en_attente') {
            return redirect()->back()->with('error', 'Cette commande ne peut plus être annulée.');
        }

        $commande->update(['status' => 'annulee']);

        return redirect()->route('commande.annuler')
            ->with('success', 'Commande annulée avec succès.');
    }
}
