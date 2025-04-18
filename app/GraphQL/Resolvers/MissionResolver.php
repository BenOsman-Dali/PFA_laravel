<?php

namespace App\GraphQL\Resolvers;

use App\Models\Mission;
use Illuminate\Support\Facades\Log;

class MissionResolver
{
    // Résoudre la création d'une mission
    public function resolveCreateMission($root, array $args)
    {
        try {
            $mission = Mission::create([
                'datedebut' => $args['datedebut'],
                'datefin' => $args['datefin'],
                'fromlocation' => $args['fromlocation'],
                'tolocation' => $args['tolocation'],
                'sujet' => $args['sujet'],
            ]);
            
            // Retourner l'ID de la mission pour vérifier
            return Mission::find($mission->id);
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de la mission : " . $e->getMessage());
            return null;
        }
    }
    

    // Résoudre la récupération d'une mission par son ID
    public function resolveMissionById($root, array $args)
    {
        return Mission::find($args['id']);
    }

    // Résoudre la récupération de toutes les missions
    public function resolveAllMissions($root, array $args)
    {
        return Mission::all();
    }
}
