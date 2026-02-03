<?php
// app/Models/Commande.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date_commande',
        'status',
        'total'
    ];

    protected $casts = [
        'date_commande' => 'datetime',
        'total' => 'decimal:2'
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les produits (via la table pivot)
     */
    public function produits()
    {
        return $this->belongsToMany(Produit::class, 'commande_produit')
                    ->withPivot('quantite', 'prix_unitaire')
                    ->withTimestamps();
    }

    /**
     * Accessor pour le statut formaté
     */
    public function getStatusFormattedAttribute()
    {
        $statuses = [
            'en_attente' => 'En attente',
            'payée' => 'Payée',
            'livrée' => 'Livrée',
            'annulée' => 'Annulée'
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Accessor pour la couleur du statut
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'en_attente' => 'yellow',
            'payée' => 'blue',
            'livrée' => 'green',
            'annulée' => 'red'
        ];

        return $colors[$this->status] ?? 'gray';
    }
}
