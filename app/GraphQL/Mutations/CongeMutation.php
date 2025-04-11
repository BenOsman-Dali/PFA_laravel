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
        ]);
    }

    public function update($root, array $args)
    {
        // Find the existing conge by ID
        $conge = Conge::findOrFail($args['id']);

        // Update the fields if they are provided in the arguments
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

        // Save the updated conge
        $conge->save();

        return $conge; // Return the updated conge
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
    
        if (isset($args['duree'])) {  // ✅ ADD THIS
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