<?php

namespace App\GraphQL\Resolvers;

use App\Models\IdTagent;
use App\Models\User;

class UserResolver
{
    public function usersByDepartment($_, array $args)
    {
        $departmentId = $args['departmentId'];

        // Fetch all agents with UFA (as ficheIdentite does internally)
        $allAgents = IdTagent::all();

        // Filter manually since 'UFA' is case-sensitive
        $filtered = $allAgents->filter(function ($agent) use ($departmentId) {
            return $agent->ufa == $departmentId; // Will work thanks to getAttribute()
        });

        // Return only required fields
        return $filtered->map(function ($agent) {
            return [
                'matricule' => $agent->idt_matag,
                'nom'       => $agent->idt_nomag,
                'prenom'    => $agent->idt_prnag,
            ];
        })->values(); // reset array keys
    }
    public function allUsers()
    {
        return User::with('modules')->get();
    }
}
