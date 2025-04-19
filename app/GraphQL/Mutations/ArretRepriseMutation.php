<?php

namespace App\GraphQL\Mutations;

use App\Models\ArretReprise;
use Illuminate\Support\Facades\Storage;

class ArretRepriseMutation
{
    public function create($_, array $args)
    {
        $path = null;

        if (isset($args['document'])) {
            $file = $args['document'];
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('certificats', $filename, 'public');
        }

        return ArretReprise::create([
            'employee_name' => $args['employee_name'],
            'position'      => $args['position'],
            'matricule' => $args['matricule'], 
            'department'    => $args['department'],
            'departmentId'  => $args['departmentId'],
            'reason'        => $args['reason'],
            'date_time'     => $args['date_time'],
            'type_arret'    => $args['type_arret'],
            'document'      => $path,
            'status_chef'   => 0,
            'status_dmb'    => 0,
        ]);
    }

    public function updateChefStatus($_, array $args)
    {
        $arret = ArretReprise::findOrFail($args['id']);
        $arret->status_chef = $args['status_chef'];
        $arret->save();

        return $arret;
    }

    public function updateDmbStatus($_, array $args)
    {
        $arret = ArretReprise::findOrFail($args['id']);
        $arret->status_dmb = $args['status_dmb'];
        $arret->save();

        return $arret;
    }
}
