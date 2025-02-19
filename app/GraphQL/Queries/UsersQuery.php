<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

class UsersQuery
{
    /**
     * Retrieve all users from the Oracle database.
     *
     * @return array
     */
    public function __invoke()
    {
        // Fetch specific fields from the users table in the Oracle database
        $users = DB::connection('oracle')->table('users')
            ->select('id', 'name', 'email') // specify the fields you want
            ->get();
        
        // Return the results as an array
        return $users;
    }
}