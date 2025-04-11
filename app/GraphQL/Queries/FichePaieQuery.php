<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

class FichePaieQuery
{
    public function resolve($root, array $args)
    {
        $records = DB::connection('oracle')
            ->table('GRH_OCT.MVTPAIE as mvt')
            ->join('GRH_OCT.INDEM as ind', 'mvt.IND_CODE', '=', 'ind.IND_CODE')
            ->select(
                'mvt.IND_CODE as ind_code',
                'ind.IND_DSG as ind_dsg',
                'mvt.MVP_MNT as mvp_mnt',
                'mvt.SENS as sens',
                'mvt.TP_PAIE as tp_paie'
            )
            ->where('mvt.IDT_MATAG', $args['idt_matag'])
            ->where('mvt.MOIS_P', $args['mois'])
            ->where('mvt.ANN_AN', $args['annee'])
            ->whereNotNull('mvt.MVP_MNT')
            ->get();

        // Separate into GAINS and RETENUES
        $gains = $records->where('sens', 1);
        $retenues = $records->where('sens', -1);

        // Calculate totals
        $salaireBrut = $gains->sum('mvp_mnt');
        $totalRetenues = $retenues->sum('mvp_mnt');
        $netAPayer = $salaireBrut - $totalRetenues;

        return [
            'gains' => $gains->values(),           // List of GAINS
            'retenues' => $retenues->values(),     // List of RETENUES
            'salaire_brut' => round($salaireBrut, 3),
            'net_a_payer' => round($netAPayer, 3),
        ];
    }
}
