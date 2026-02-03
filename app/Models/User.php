<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }

    public function getCommandesRecentesAttribute()
    {
        return $this->commandes()->orderBy('created_at', 'desc')->limit(5)->get();
    }

    public function getTotalDepenseAttribute()
    {
        return $this->commandes()->where('status', '!=', 'annulee')->sum('total');
    }
}
