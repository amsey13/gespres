<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricule',
        'nom_complet',
        'telephone',
        'fonction',
        'email',
        'direction',
        'status',
        'photo',
    ];

    public function presences()
    {
        return $this->hasMany(Presence::class);
    }
}
