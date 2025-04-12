<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

class FichePaieQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];
        $annee = $args['annee'];
        $mois = $args['mois'];

  // ✅ Corrected Fetch Identity
$identity = DB::connection('oracle')
->table('GRH_OCT.IDTAGENT')
->select(
    'IDT_MATAG',
    'IDT_NOMAG as NOM',    // Column aliasing
    'IDT_PRNAG as PRENOM',
    'IDT_FON_CODE as POSTE',    // You have FONCTION code, no direct POSTE
    'IDT_AFFECT_GEO as SERVICE', // Probably affectation field
    'RIB',  // Check if RIB exists exactly like this
    'IDT_BNK as BANQUE'   // Bank code
)
->where('IDT_MATAG', $idt_matag)
->first();


        // Fetch gains and retenues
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
            ->where('mvt.IDT_MATAG', $idt_matag)
            ->where('mvt.ANN_AN', $annee)
            ->where('mvt.MOIS_P', $mois)
            ->whereNotNull('mvt.MVP_MNT')
            ->get();

        // Split into gains and retenues
        $gains = $records->filter(fn($item) => $item->sens == 1 || $item->sens == 2)->values();
        $retenues = $records->filter(fn($item) => $item->sens == -1)->values();

        // Calculate totals
        $salaireBrut = $gains->sum('mvp_mnt');
        $totalRetenues = $retenues->sum('mvp_mnt');
        $netAPayer = $salaireBrut - $totalRetenues;

        return [
            'identity' => $identity,
            'gains' => $gains,
            'retenues' => $retenues,
            'salaire_brut' => round($salaireBrut, 3),
            'total_retenues' => round($totalRetenues, 3),
            'net_a_payer' => round($netAPayer, 3),
        ];
    }
}
