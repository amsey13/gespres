<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    use HasFactory;

    protected $fillable = [
        'employe_id',
        'departement',
        'jour',
        'heure_arrive',
        'heure_depart',
        'statut',
    ];

    /**
     * 🔗 Relation : une présence appartient à un employé
     */
    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
