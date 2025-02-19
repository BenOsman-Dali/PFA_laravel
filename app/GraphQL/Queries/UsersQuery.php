<?php

namespace App\GraphQL\Queries;

use App\Models\User;
use DB;
class UsersQuery
{
    /**
     * Retrieve all users.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function __invoke()
    {
        $param =  DB::connection('oracle')->table('users')->get();   
        
    }
}