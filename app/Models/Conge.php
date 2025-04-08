<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conge extends Model
{
    use HasFactory;

    protected $table = 'conges'; // Specify the table name if different from convention
    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'datedebut',
        'datefin',
        'duree',
        'etatchef',
        'etatrh',
    ];
}