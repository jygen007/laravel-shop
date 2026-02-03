<?php
// app/Models/Stock.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'produit_id',
        'quantite'
    ];

    /**
     * Relation avec le produit
     */
    public function produit()
    {
        return $this->belongsTo(Produit::class);
    }

    /**
     * Accessor pour le niveau de stock
     */
    public function getNiveauStockAttribute()
    {
        if ($this->quantite == 0) {
            return 'epuise';
        } elseif ($this->quantite < 10) {
            return 'faible';
        } else {
            return 'bon';
        }
    }

    /**
     * Accessor pour la couleur du niveau de stock
     */
    public function getCouleurStockAttribute()
    {
        $couleurs = [
            'epuise' => 'red',
            'faible' => 'yellow',
            'bon' => 'green'
        ];

        return $couleurs[$this->niveau_stock];
    }

    /**
     * Accessor pour le libellé du niveau de stock
     */
    public function getLibelleStockAttribute()
    {
        $libelles = [
            'epuise' => 'Épuisé',
            'faible' => 'Stock faible',
            'bon' => 'En stock'
        ];

        return $libelles[$this->niveau_stock];
    }
}
