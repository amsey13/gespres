<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

     protected $fillable = ['nom', 'direction', 'etat'];

    public function agence()
    {
        return $this->belongsTo(AgenceDirection::class, 'id_agence_direction');
    }
}
