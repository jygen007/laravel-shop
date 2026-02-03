<?php
// app/Http/Controllers/Admin/MarqueController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marque;
use Illuminate\Http\Request;

class MarqueController extends Controller
{
    /**
     * Afficher la liste des marques
     */
    public function index()
    {
        $marques = Marque::withCount('produits')->latest()->paginate(10);

        return view('admin.marques.index', compact('marques'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        return view('admin.marques.create');
    }

    /**
     * Enregistrer une nouvelle marque
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100|unique:marques,nom',
        ]);

        Marque::create([
            'nom' => $request->nom,
        ]);

        return redirect()->route('admin.marques.index')
            ->with('success', 'Marque créée avec succès!');
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Marque $marque)
    {
        return view('admin.marques.edit', compact('marque'));
    }

    /**
     * Mettre à jour une marque
     */
    public function update(Request $request, Marque $marque)
    {
        $request->validate([
            'nom' => 'required|string|max:100|unique:marques,nom,' . $marque->id,
        ]);

        $marque->update([
            'nom' => $request->nom,
        ]);

        return redirect()->route('admin.marques.index')
            ->with('success', 'Marque modifiée avec succès!');
    }

    /**
     * Supprimer une marque
     */
    public function destroy(Marque $marque)
    {
        // Vérifier si la marque a des produits
        if ($marque->produits()->exists()) {
            return redirect()->route('admin.marques.index')
                ->with('error', 'Impossible de supprimer cette marque car elle est utilisée par des produits.');
        }

        $marque->delete();

        return redirect()->route('admin.marques.index')
            ->with('success', 'Marque supprimée avec succès!');
    }
}
