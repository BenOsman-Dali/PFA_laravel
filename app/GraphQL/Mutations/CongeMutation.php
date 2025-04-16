<?php

namespace App\GraphQL\Mutations;

use App\Models\Conge;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class CongeMutation {

    // Create method to handle the file upload and saving it in 'public/certificats'
    public function create($root, array $args)
    {
        Log::info('Creating Conge with input:', $args);  // Log the input

        $filePath = null;

        if (isset($args['certificat']) && $args['certificat']) {
            Log::info('File received:', [$args['certificat']]);  // Log the file info

            // Generate a unique file name and store the file
            $file = $args['certificat'];  // Get the file from the mutation
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->move(public_path('certificats'), $fileName);  // Store file in 'public/certificats' folder

            Log::info('File stored at path:', [$filePath]);  // Log the file storage path
        }

        // Now create the new Conge record and save it
        $conge = Conge::create([
            'nom' => $args['nom'],
            'prenom' => $args['prenom'],
            'matricule' => $args['matricule'],
         //   'chefName' => $args['chefName'],
          //  'chefID' => $args['chefID'],
            'prenom' => $args['prenom'],
            'matricule' => $args['matricule'],
            'datedebut' => $args['datedebut'],
            'datefin' => $args['datefin'],
            'datedebutchef' => $args['datedebutchef'],
            'datefinchef' => $args['datefinchef'],
            'duree' => $args['duree'],
            'etatchef' => $args['etatchef'],
            'etatrh' => $args['etatrh'],
            'typeconge' => $args['typeconge'],
            'typecongear' => $args['typecongear'],

            'certificat' => $filePath ? 'certificats/'.$fileName : null,  // Save file path or null
        ]);

        Log::info('Conge created successfully:', $conge->toArray());  // Log the created Conge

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
        if (isset($args['typecongear'])) {
            $conge->typeconge = $args['typecongear'];
        }

        $conge->save();

        return $conge;
    }

    public function updateByChef($root, array $args)
    {
        $conge = \App\Models\Conge::findOrFail($args['id']);
    
        $conge->update([
            'datedebutchef' => $args['datedebutchef'] ?? $conge->datedebut,
            'datefinchef' => $args['datefinchef'] ?? $conge->datefin,
            'duree' => $args['duree'] ?? $conge->duree,
            'etatchef' => $args['etatchef'] ?? $conge->etatchef,
            'replacementName' => $args['replacementName'] ?? $conge->replacementName,
            'replacementMatricule' => $args['replacementMatricule'] ?? $conge->replacementMatricule,
            'chefID' => $args['chefID'] ?? $conge->chefID,
            'chefName' => $args['chefName'] ?? $conge->chefName,
        ]);
    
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