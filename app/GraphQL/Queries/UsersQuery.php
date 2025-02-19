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
        $users = DB::connection('oracle')->table('USERS')
            ->select('UTIL', 'COD_CENT') // specify the fields you want
            ->get();
        
        // Prepare an array to hold formatted users
        $formattedUsers = [];

        // Loop through each user and format the data
        foreach ($users as $user) {
            $formattedUsers[] = [
                'UTIL' => $user->UTIL,   // Access properties using -> instead of []
                'COD_CENT' => $user->COD_CENT,
            ];
        }
        
        // Return the formatted results as an array
        return $formattedUsers;
    }
}