<?php
namespace App\GraphQL\Resolvers;

use App\Models\Conge;
use App\Models\User;

class CongeResolver {
    public function resolveConges($root, array $args) {
        return Conge::all();
    }
    public function resolveCongesByMatricule($root, array $args)
    {
        return Conge::where('matricule', $args['matricule'])->get();
    }
    public function resolveCongesByDepartment($_, array $args)
    {
        // Find all users in the same department
        $usersInDepartment = User::where('department', $args['department'])->pluck('matricule');

        // Return only conges where etatchef is 'en attente'
        return Conge::whereIn('matricule', $usersInDepartment)
                    ->where('etatchef', 'en attente')
                    ->get();
    }

    // Query for RH
    public function resolveAllConges()
    {
        // Return all conges where etatrh is 'en attente'
        return Conge::where('etatrh', 'en attente')->get();
    }
}