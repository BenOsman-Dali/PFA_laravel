<?php

namespace App\GraphQL\Mutations;

use App\Models\Conge;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class CongeMutation {

    // Create method to handle the file upload and saving it in 'public/certificats'
    public function create($root, array $args)
    {
        $filePath = null;  // Initialize the filePath as null
    
        // Check if the file is provided, if it's not provided, set it to null
        if (isset($args['certificat']) && $args['certificat']) {
            $file = $args['certificat'];  // Get the file from GraphQL mutation
            
            // Generate a unique file name and store the file
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->move(public_path('certificats'), $fileName);  // Store the file
        }
    
        // Now create the new Conge record and save it
        $conge = Conge::create([
            'nom' => $args['nom'],
            'prenom' => $args['prenom'],
            'matricule' => $args['matricule'],
            'datedebut' => $args['datedebut'],
            'datefin' => $args['datefin'],
            'duree' => $args['duree'],
            'etatchef' => $args['etatchef'],
            'etatrh' => $args['etatrh'],
            'typeconge' => $args['typeconge'],
            // Save the file path or null (if no file uploaded)
            'certificat' => $filePath ? 'certificats/' . $fileName : null,  // Save file path or null
        ]);
    
        return $conge;
    }
    
    

    // Update method to handle updating the file if provided
    public function update($root, array $args)
    {
        $conge = Conge::findOrFail($args['id']);

        // Handle file upload if provided
        if (isset($args['certificat'])) {
            $file = $args['certificat'];
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->move(public_path('certificats'), $fileName);  // Store the file in the 'public/certificats' folder

            // Update the file path in the database
            $conge->certificat = 'certificats/'.$fileName;  // Save file path relative to 'public'
        }

        // Update other fields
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
        if (isset($args['typeconge'])) {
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