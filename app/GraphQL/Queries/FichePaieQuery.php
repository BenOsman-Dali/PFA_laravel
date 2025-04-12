<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

class FichePaieQuery
{
    public function resolve($root, array $args)
    {
        // ✅ Fetch identity details
        $identity = DB::connection('oracle')
            ->table('GRH_OCT.AGENT')
            ->select(
                'IDT_MATAG',
                'NOM',
                'PRENOM',
                'POSTE',
                'SERVICE',
                'BANQUE',
                'RIB'
            )
            ->where('IDT_MATAG', $args['idt_matag'])
            ->first();

        // ✅ Fetch movement (gain/retenue) details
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
            ->where('mvt.ANN_AN', $args['annee'])
            ->where('mvt.MOIS_P', $args['mois'])
            ->whereNotNull('mvt.MVP_MNT')
            ->get();

        // ✅ Split into gains/retenues
        $gains = $records->filter(fn($item) => $item->sens == 1 || $item->sens == 2);
        $retenues = $records->filter(fn($item) => $item->sens == -1);

        // ✅ Calculate total amounts
        $salaireBrut = $gains->sum('mvp_mnt');
        $totalRetenues = $retenues->sum('mvp_mnt');
        $netAPayer = $salaireBrut - $totalRetenues;

        return [
            'identity' => $identity,
            'gains' => $gains->values(),
            'retenues' => $retenues->values(),
            'salaire_brut' => round($salaireBrut, 3),
            'net_a_payer' => round($netAPayer, 3),
        ];
    }
}
