<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index()
    {
        // Récupérer 3 produits différents depuis la table "produits"
        $produits = Produit::limit(3)->get();

        return view('accueil', compact('produits'));
    }
}
