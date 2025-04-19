<?php

namespace App\GraphQL\Mutations;

use App\Models\ArretReprise;
use Illuminate\Support\Facades\Storage;

class ArretRepriseMutation
{
    public function create($_, array $args)
    {
        $storedFiles = [];
    
        if (isset($args['document'])) {
            foreach ($args['document'] as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('arret_reprise', $filename, 'public');
                $storedFiles[] = $filename;
            }
        }
    
        return ArretReprise::create([
            'employee_name' => $args['employee_name'],
            'position'      => $args['position'],
            'matricule'     => $args['matricule'],
            'department'    => $args['department'],
            'departmentId'  => $args['departmentId'],
            'reason'        => $args['reason'],
            'date_time'     => $args['date_time'],
            'type_arret'    => $args['type_arret'],
            'documents'     => $storedFiles, // <-- tableau au lieu d'un seul document
            'status_chef'   => 0,
            'status_rh'     => 0,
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
        $arret->status_rh = $args['status_rh'];
        $arret->save();

        return $arret;
    }
}
