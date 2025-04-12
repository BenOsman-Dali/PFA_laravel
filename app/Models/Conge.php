<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conge extends Model
{
    use HasFactory;

    protected $table = 'conges'; // Explicitly defining the table

    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'datedebut',
        'datefin',
        'duree',
        'etatchef',
        'etatrh',
        'typeconge',
        'certificat',
    ];
}
