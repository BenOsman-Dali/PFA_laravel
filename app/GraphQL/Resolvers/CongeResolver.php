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

        // Return conges of these users
        return Conge::whereIn('matricule', $usersInDepartment)->get();
    }

    public function resolveAllConges()
    {
        return Conge::all();
    }
}