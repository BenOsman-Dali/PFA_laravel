<?php

namespace App\GraphQL\Resolvers;

use App\Models\UserOracle;

class UsersResolver
{
    /**
     * Resolve the users data from the Oracle database.
     *
     * @return array
     */
    public function resolveUsers($root, array $args)
    {
        // Fetch all users using the UserOracle model
        $users = UserOracle::all(); // Retrieve all users
        dd($users); // Debug the data returned from the database

        // Map and format the users data
        return $users->map(function ($user) {
            return [
                'UTIL' => $user->UTIL,     // Access properties using Eloquent
                'COD_CENT' => $user->COD_CENT,
            ];
        })->toArray(); // Convert to array for GraphQL response

    }
}