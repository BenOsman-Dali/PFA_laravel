<?php

namespace App\GraphQL\Queries;

use App\Models\User;

class UsersQuery
{
    /**
     * Retrieve all users.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function __invoke()
    {
        return User::all();
    }
}