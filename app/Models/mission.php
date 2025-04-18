<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    use HasFactory;

    // Le nom de la table dans la base de données
    protected $table = 'missions';

    // Les champs que l'on peut remplir (mass assignment)
    protected $fillable = [
        'datedebut',
        'datefin',
        'fromlocation',
        'tolocation',
        'sujet',
    ];

    // Format des dates
    protected $dates = ['datedebut', 'datefin'];
}
