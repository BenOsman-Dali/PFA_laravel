<?php
namespace App\GraphQL\Resolvers;

use App\Models\Conge;

class CongeResolver {
    public function resolveConges($root, array $args) {
        return Conge::all();
    }
}