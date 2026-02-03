<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class FavorisController extends Controller
{
    // FavorisController.php
    public function ajouter(Produit $produit)
    {
        // Logique d'ajout aux favoris
        return back()->with('success', 'Produit ajouté aux favoris !');
    }
}
