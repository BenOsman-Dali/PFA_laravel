<?php

namespace App\GraphQL\Queries;

use App\Models\IdTagent;

class ChauffeurQuery
{
    public function getChauffeursEnActivite(): array
    {
        $chauffeurCodes = [7, 19, 20, 33, 42]; // Les codes emploi des chauffeurs

        return IdTagent::where('IDT_POS_CODE', 15) // TITULAIRE
            ->whereIn('IDT_EMP_CODE', $chauffeurCodes)
            ->where(function ($query) {
                $query->whereNull('RGH_TYPE')
                      ->orWhereRaw("TRIM(RGH_TYPE) != 'D'");
            })
            ->orderBy('IDT_NOMAG')
            ->get(['IDT_MATAG', 'IDT_NOMAG', 'IDT_PRNAG'])
            ->toArray();
    }
}
