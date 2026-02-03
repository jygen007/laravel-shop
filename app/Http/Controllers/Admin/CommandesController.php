<?php
// app/Http/Controllers/Admin/CommandeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\User;
use Illuminate\Http\Request;

class CommandesController extends Controller
{
    /**
     * Afficher la liste des commandes
     */
    public function index()
    {
        $commandes = Commande::with(['user', 'produits'])
                            ->latest()
                            ->paginate(10);

        // Statistiques des commandes
        $stats = [
            'total' => Commande::count(),
            'en_attente' => Commande::where('status', 'en_attente')->count(),
            'payees' => Commande::where('status', 'payée')->count(),
            'livrees' => Commande::where('status', 'livrée')->count(),
            'annulees' => Commande::where('status', 'annulée')->count(),
        ];

        return view('admin.commandes.index', compact('commandes', 'stats'));
    }

    /**
     * Afficher le détail d'une commande
     */
    public function show(Commande $commande)
    {
        $commande->load(['user', 'produits.marque', 'produits.categorie']);

        return view('admin.commandes.show', compact('commande'));
    }

    /**
     * Mettre à jour le statut d'une commande
     */
    public function updateStatus(Request $request, Commande $commande)
    {
        $request->validate([
            'status' => 'required|in:en_attente,payée,livrée,annulée'
        ]);

        $ancien_statut = $commande->status;
        $commande->update(['status' => $request->status]);

        return redirect()->route('admin.commandes.show', $commande)
            ->with('success', "Statut de la commande #{$commande->id} mis à jour de '{$ancien_statut}' à '{$request->status}'");
    }

    
}
