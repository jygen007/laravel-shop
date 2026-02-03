<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Marque;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::query()->with(['marque', 'categorie']);

        // Filtre par recherche
        if ($request->has('search') && $request->search != '') {
            $query->where('nom', 'like', '%' . $request->search . '%')
                  ->orWhere('modele', 'like', '%' . $request->search . '%');
        }

        // Filtre par catégorie
        if ($request->has('categorie') && $request->categorie != '') {
            $query->where('categorie_id', $request->categorie);
        }

        // Filtre par marque
        if ($request->has('marque') && $request->marque != '') {
            $query->whereHas('marque', function($q) use ($request) {
                $q->where('id', $request->marque);
            });
        }

        // Filtre par prix
        if ($request->has('prix_min') && $request->prix_min != '') {
            $query->where('prix', '>=', $request->prix_min);
        }

        if ($request->has('prix_max') && $request->prix_max != '') {
            $query->where('prix', '<=', $request->prix_max);
        }

        // Tri
        $sort = $request->get('sort', 'nouveautes');
        switch ($sort) {
            case 'prix_croissant':
                $query->orderBy('prix', 'asc');
                break;
            case 'prix_decroissant':
                $query->orderBy('prix', 'desc');
                break;
            case 'nom':
                $query->orderBy('nom', 'asc');
                break;
            default: // nouveautes
                $query->orderBy('created_at', 'desc');
                break;
        }

        $produits = $query->paginate(12);
        $categories = Categorie::all();
        $marques = Marque::all();

        return view('produit', compact('produits', 'categories', 'marques'));
    }

    public function show($id)
    {
        $produit = Produit::findOrFail($id);
        return view('produit.show', compact('produit'));
    }
}
