<?php
// app/Http/Controllers/Admin/StockController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Models\Produit;
use Illuminate\Http\Request;

class StocksController extends Controller
{
    /**
     * Afficher la liste des stocks
     */
    public function index()
    {
        $stocks = Stock::with('produit.marque', 'produit.categorie')
                      ->latest()
                      ->paginate(10);

        // Produits sans stock
        $produitsSansStock = Produit::whereDoesntHave('stock')->get();

        // Statistiques
        $stats = [
            'total_produits' => Produit::count(),
            'avec_stock' => Stock::count(),
            'sans_stock' => $produitsSansStock->count(),
            'stock_faible' => Stock::where('quantite', '<', 10)->count(),
            'stock_epuise' => Stock::where('quantite', 0)->count(),
        ];

        return view('admin.stocks.index', compact('stocks', 'produitsSansStock', 'stats'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $produits = Produit::whereDoesntHave('stock')->get();
        return view('admin.stocks.create', compact('produits'));
    }

    /**
     * Enregistrer un nouveau stock
     */
    public function store(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id|unique:stocks,produit_id',
            'quantite' => 'required|integer|min:0',
        ]);

        Stock::create([
            'produit_id' => $request->produit_id,
            'quantite' => $request->quantite,
        ]);

        return redirect()->route('admin.stocks.index')
            ->with('success', 'Stock créé avec succès!');
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Stock $stock)
    {
        $stock->load('produit.marque', 'produit.categorie');
        return view('admin.stocks.edit', compact('stock'));
    }

    /**
     * Mettre à jour un stock
     */
    public function update(Request $request, Stock $stock)
    {
        $request->validate([
            'quantite' => 'required|integer|min:0',
        ]);

        $stock->update([
            'quantite' => $request->quantite,
        ]);

        return redirect()->route('admin.stocks.index')
            ->with('success', 'Stock mis à jour avec succès!');
    }

    /**
     * Supprimer un stock
     */
    public function destroy(Stock $stock)
    {
        $stock->delete();

        return redirect()->route('admin.stocks.index')
            ->with('success', 'Stock supprimé avec succès!');
    }
}
