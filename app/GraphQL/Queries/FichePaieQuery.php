<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\Log; // at the top
use App\Models\IdTagent;
use Illuminate\Support\Facades\DB;

class FichePaieQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];
        $annee = $args['annee'];
        $mois = $args['mois'];

        Log::debug('Received arguments:', [
            'idt_matag' => $idt_matag,
            'annee' => $annee,
            'mois' => $mois
        ]);

        // Fetch identity
        $rawIdentity = IdTagent::select(
                'IDT_MATAG',
                'IDT_NOMAG',
                'IDT_PRNAG',
                'IDT_FON_CODE',
                'IDT_AFFECT_GEO',
                'IDT_BNK',
                'RIB'
            )
            ->where('IDT_MATAG', (int) $idt_matag)
            ->first();

        Log::debug('Fetched raw identity:', [
            'rawIdentity' => $rawIdentity
        ]);

        $identity = null;
        if ($rawIdentity) {
            $identity = [
                'IDT_MATAG' => $rawIdentity->IDT_MATAG ?? '',
                'NOM'       => $rawIdentity->IDT_NOMAG ?? '',
                'PRENOM'    => $rawIdentity->IDT_PRNAG ?? '',
                'POSTE'     => $rawIdentity->IDT_FON_CODE ?? '',
                'SERVICE'   => $rawIdentity->IDT_AFFECT_GEO ?? '',
                'BANQUE'    => $rawIdentity->IDT_BNK ?? '',
                'RIB'       => $rawIdentity->RIB ?? '',
            ];
        }

        Log::debug('Mapped identity:', [
            'identity' => $identity
        ]);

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

        Log::debug('Fetched records:', [
            'records' => $records
        ]);

        $gains = $records->filter(fn($item) => $item->sens == 1 || $item->sens == 2)->values();
        $retenues = $records->filter(fn($item) => $item->sens == -1)->values();

        $salaireBrut = $gains->sum('mvp_mnt');
        $totalRetenues = $retenues->sum('mvp_mnt');
        $netAPayer = $salaireBrut - $totalRetenues;

        return [
            'identity' => $identity,
            'gains' => $gains,
            'retenues' => $retenues,
            'salaire_brut' => round($salaireBrut, 3),
            'net_a_payer' => round($netAPayer, 3),
        ];
    }
}
