<?php
namespace App\GraphQL\Mutations;

use App\Models\Conge;

class CongeMutation {
    public function create($root, array $args) {
        return Conge::create([
            'nom' => $args['nom'],
            'prenom' => $args['prenom'],
            'datedebut' => $args['datedebut'],
            'datefin' => $args['datefin'],
            'duree' => $args['duree'],
            'etatchef' => $args['etatchef'],
            'etatrh' => $args['etatrh'],
        ]);
    }
}