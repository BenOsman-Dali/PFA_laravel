<?php

namespace App\GraphQL\Mutations;

use App\Models\Conge;

class CongeMutation {
    public function create($root, array $args) {
        return Conge::create([
            'nom' => $args['nom'],
            'prenom' => $args['prenom'],
            'matricule' => $args['matricule'],
            'datedebut' => $args['datedebut'],
            'datefin' => $args['datefin'],
            'duree' => $args['duree'],
            'etatchef' => $args['etatchef'],
            'etatrh' => $args['etatrh'],
            'typeconge' => $args['typeconge'], // newly added
        ]);
    }

    public function update($root, array $args)
    {
        $conge = Conge::findOrFail($args['id']);

        if (isset($args['nom'])) {
            $conge->nom = $args['nom'];
        }
        if (isset($args['prenom'])) {
            $conge->prenom = $args['prenom'];
        }
        if (isset($args['datedebut'])) {
            $conge->datedebut = $args['datedebut'];
        }
        if (isset($args['datefin'])) {
            $conge->datefin = $args['datefin'];
        }
        if (isset($args['duree'])) {
            $conge->duree = $args['duree'];
        }
        if (isset($args['etatchef'])) {
            $conge->etatchef = $args['etatchef'];
        }
        if (isset($args['etatrh'])) {
            $conge->etatrh = $args['etatrh'];
        }
        if (isset($args['typeconge'])) { // newly added
            $conge->typeconge = $args['typeconge'];
        }

        $conge->save();

        return $conge;
    }

    public function updateByChef($root, array $args)
    {
        $conge = Conge::findOrFail($args['id']);

        if (isset($args['datedebut'])) {
            $conge->datedebut = $args['datedebut'];
        }

        if (isset($args['datefin'])) {
            $conge->datefin = $args['datefin'];
        }

        if (isset($args['etatchef'])) {
            $conge->etatchef = $args['etatchef'];
        }

        if (isset($args['duree'])) {
            $conge->duree = $args['duree'];
        }

        $conge->save();
        return $conge;
    }

    public function updateByRH($root, array $args)
    {
        $conge = Conge::findOrFail($args['id']);
        $conge->etatrh = $args['etatrh'];
        $conge->save();
        return $conge;
    }
}
