<?php

namespace App\GraphQL\Resolvers;

use App\Models\IdTagent;

class UserResolver
{
    public function usersByDepartment($_, array $args)
    {
        $departmentId = $args['departmentId'];

        return IdTagent::where('UFA', $departmentId)
            ->select([
                'IDT_MATAG as matricule',
                'IDT_NOMAG as nom',
                'IDT_PRNAG as prenom',
            ])
            ->get();
    }
}
