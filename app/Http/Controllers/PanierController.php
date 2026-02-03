<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class PanierController extends Controller
{
    public function index()
    {
        $panier = session()->get('panier', []);
        $total = 0;

        // Calculer le total
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        return view('panier.index', compact('panier', 'total'));
    }

    public function ajouter(Produit $produit)
    {
        $panier = session()->get('panier', []);

        // Vérifier si le produit est déjà dans le panier
        if (isset($panier[$produit->id])) {
            $panier[$produit->id]['quantite']++;
        } else {
            $panier[$produit->id] = [
                'id' => $produit->id,
                'nom' => $produit->nom,
                'prix' => $produit->prix,
                'quantite' => 1,
                'image' => $produit->image,
                'marque' => $produit->marque->nom,
                'couleur' => $produit->couleur,
                'taille' => $produit->taille
            ];
        }

        session()->put('panier', $panier);

        return redirect()->route('panier.index')
            ->with('success', 'Produit ajouté au panier !');
    }

    public function supprimer(Produit $produit)
    {
        $panier = session()->get('panier', []);

        if (isset($panier[$produit->id])) {
            unset($panier[$produit->id]);
            session()->put('panier', $panier);
        }

        return redirect()->route('panier.index')
            ->with('success', 'Produit retiré du panier !');
    }

    public function vider()
    {
        session()->forget('panier');

        return redirect()->route('panier.index')
            ->with('success', 'Panier vidé !');
    }

    public function mettreAJour(Request $request, Produit $produit)
    {
        $panier = session()->get('panier', []);
        $quantite = $request->input('quantite');

        if ($quantite > 0 && isset($panier[$produit->id])) {
            $panier[$produit->id]['quantite'] = $quantite;
            session()->put('panier', $panier);
        }

        return redirect()->route('panier.index')
            ->with('success', 'Quantité mise à jour !');
    }
}
