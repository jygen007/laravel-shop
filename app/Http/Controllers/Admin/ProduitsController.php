<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Marque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProduitsController extends Controller
{
    /**
     * Afficher la liste des produits
     */
    public function index()
    {
        $produits = Produit::with(['categorie', 'marque'])
                          ->latest()
                          ->paginate(10);

        return view('admin.produits.index', compact('produits'));
    }

    /**
     * Afficher le formulaire de création
     */
    public function create()
    {
        $categories = Categorie::all();
        $marques = Marque::all();

        return view('admin.produits.create', compact('categories', 'marques'));
    }

    /**
     * Enregistrer un nouveau produit - SOLUTION ULTIME
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'nom' => 'required|string|max:255',
            'categorie_id' => 'required|exists:categories,id',
            'marque_id' => 'required|exists:marques,id',
            'modele' => 'nullable|string|max:255',
            'couleur' => 'nullable|string|max:255',
            'taille' => 'nullable|string|max:255',
            'prix' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Gestion de l'image - SOLUTION SIMPLIFIÉE
        $imageName = null;

        if ($request->hasFile('image')) {
            try {
                // Créer le dossier s'il n'existe pas
                $dossierUpload = public_path('images/produits');
                if (!File::exists($dossierUpload)) {
                    File::makeDirectory($dossierUpload, 0755, true);
                }

                // Générer un nom unique
                $imageName = 'produit_' . time() . '_' . uniqid() . '.' . $request->image->getClientOriginalExtension();

                // Déplacer l'image directement dans public/images/produits
                $request->image->move($dossierUpload, $imageName);

                // Stocker juste le nom du fichier dans la base de données
                $imageName = 'images/produits/' . $imageName;

            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Erreur upload image: ' . $e->getMessage());
            }
        }

        // Création du produit
        try {
            Produit::create([
                'nom' => $request->nom,
                'categorie_id' => $request->categorie_id,
                'marque_id' => $request->marque_id,
                'modele' => $request->modele,
                'couleur' => $request->couleur,
                'taille' => $request->taille,
                'prix' => $request->prix,
                'description' => $request->description,
                'image' => $imageName, // Stocke le chemin relatif
            ]);

            return redirect()->route('admin.produits.index')
                ->with('success', 'Produit créé avec succès!');

        } catch (\Exception $e) {
            // En cas d'erreur, supprimer l'image uploadée
            if ($imageName && File::exists(public_path($imageName))) {
                File::delete(public_path($imageName));
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur création produit: ' . $e->getMessage());
        }
    }

    /**
     * Afficher le formulaire d'édition
     */
    public function edit(Produit $produit)
    {
        $categories = Categorie::all();
        $marques = Marque::all();

        return view('admin.produits.edit', compact('produit', 'categories', 'marques'));
    }

    /**
     * Mettre à jour un produit - SOLUTION ULTIME
     */
    public function update(Request $request, Produit $produit)
    {
        // Validation
        $request->validate([
            'nom' => 'required|string|max:255',
            'categorie_id' => 'required|exists:categories,id',
            'marque_id' => 'required|exists:marques,id',
            'modele' => 'nullable|string|max:255',
            'couleur' => 'nullable|string|max:255',
            'taille' => 'nullable|string|max:255',
            'prix' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $ancienneImage = $produit->image;
        $nouvelleImage = $produit->image;

        // Gestion de la nouvelle image
        if ($request->hasFile('image')) {
            try {
                // Créer le dossier s'il n'existe pas
                $dossierUpload = public_path('images/produits');
                if (!File::exists($dossierUpload)) {
                    File::makeDirectory($dossierUpload, 0755, true);
                }

                // Générer un nom unique
                $imageName = 'produit_' . time() . '_' . uniqid() . '.' . $request->image->getClientOriginalExtension();

                // Déplacer la nouvelle image
                $request->image->move($dossierUpload, $imageName);

                // Stocker le nouveau chemin
                $nouvelleImage = 'images/produits/' . $imageName;

            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Erreur upload image: ' . $e->getMessage());
            }
        }

        // Mise à jour du produit
        try {
            $produit->update([
                'nom' => $request->nom,
                'categorie_id' => $request->categorie_id,
                'marque_id' => $request->marque_id,
                'modele' => $request->modele,
                'couleur' => $request->couleur,
                'taille' => $request->taille,
                'prix' => $request->prix,
                'description' => $request->description,
                'image' => $nouvelleImage,
            ]);

            // Si une nouvelle image a été uploadée, supprimer l'ancienne
            if ($request->hasFile('image') && $ancienneImage && File::exists(public_path($ancienneImage))) {
                File::delete(public_path($ancienneImage));
            }

            return redirect()->route('admin.produits.index')
                ->with('success', 'Produit modifié avec succès!');

        } catch (\Exception $e) {
            // En cas d'erreur, supprimer la nouvelle image
            if ($request->hasFile('image') && $nouvelleImage && File::exists(public_path($nouvelleImage))) {
                File::delete(public_path($nouvelleImage));
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur modification produit: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer un produit - SOLUTION ULTIME
     */
    public function destroy(Produit $produit)
    {
        try {
            $imagePath = $produit->image;

            // Supprimer le produit
            $produit->delete();

            // Supprimer l'image associée si elle existe
            if ($imagePath && File::exists(public_path($imagePath))) {
                File::delete(public_path($imagePath));
            }

            return redirect()->route('admin.produits.index')
                ->with('success', 'Produit supprimé avec succès!');

        } catch (\Exception $e) {
            return redirect()->route('admin.produits.index')
                ->with('error', 'Erreur suppression produit: ' . $e->getMessage());
        }
    }
}
