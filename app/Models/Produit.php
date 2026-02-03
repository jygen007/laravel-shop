<?php
// app/Models/Produit.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie_id',
        'marque_id',
        'nom',
        'modele',
        'couleur',
        'taille',
        'prix',
        'description',
        'image'
    ];

    /**
     * Relation avec la catégorie
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Relation avec la marque
     */
    public function marque()
    {
        return $this->belongsTo(Marque::class);
    }

    /**
     * Relation avec le stock
     */
    public function stock()
    {
        return $this->hasOne(Stock::class);
    }

    /**
     * Accessor pour l'URL de l'image - ULTRA SIMPLE
     */
    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path($this->image))) {
            return asset($this->image);
        }

        // Image par défaut si rien n'existe
        return asset('images/default-product.jpg');
    }

    /**
     * Accessor pour le prix formaté
     */
    public function getPrixFormateAttribute()
    {
        return number_format($this->prix, 2, ',', ' ') . ' Ar';
    }
}
