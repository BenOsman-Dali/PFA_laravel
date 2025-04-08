<?php
namespace App\GraphQL\Resolvers;

use App\Models\Conge;

class CongeResolver {
    public function resolveConges($root, array $args) {
        return Conge::all();
    }
    public function resolveCongesByMatricule($root, array $args)
    {
        return Conge::where('matricule', $args['matricule'])->get();
    }
}