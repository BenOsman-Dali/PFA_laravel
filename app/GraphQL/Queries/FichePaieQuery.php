<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

class FichePaieQuery
{
    public function resolve($root, array $args)
    {
        $query = DB::connection('oracle')
            ->table('GRH_OCT.MVTPAIE as mvt')
            ->join('GRH_OCT.INDEM as ind', 'mvt.IND_CODE', '=', 'ind.IND_CODE')
            ->select(
                'mvt.IND_CODE as ind_code',
                'ind.IND_DSG as ind_dsg',
                'mvt.MVP_MNT as mvp_mnt',
                'mvt.SENS as sens',
                'mvt.TP_PAIE as tp_paie'
            )
            ->where('mvt.IDT_MATAG', $args['idt_matag']); // 🛑 Keep only the MATAG filter

        // 👉 Only add mois and annee filter if provided
       /* if (isset($args['mois']) && isset($args['annee'])) {
            $query->where('mvt.MOIS_P', $args['mois'])
                  ->where('mvt.ANNEE_P', $args['annee']);
        }*/

        return $query->get();
    }
}
