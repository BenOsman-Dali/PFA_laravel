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
            // Création de la mission
            $mission = Mission::create([
                'datedebut' => $args['datedebut'],
                'datefin' => $args['datefin'],
                'fromlocation' => $args['fromlocation'],
                'tolocation' => $args['tolocation'],
                'sujet' => $args['sujet'],
            ]);
            
            return $mission;
        } catch (\Exception $e) {
            Log::error("Erreur lors de la création de la mission : " . $e->getMessage());
            return null; // ou gérer l'exception selon tes besoins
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
