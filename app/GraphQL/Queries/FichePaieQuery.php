<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\Log;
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

        // ✅ Fetch identity with Poste label and Bank name
        $rawIdentity = DB::connection('oracle')
            ->table('GRH_OCT.IDTAGENT as a')
            ->leftJoin('GRH_OCT.FONCTION as f', 'a.IDT_FON_CODE', '=', 'f.FON_CODE')
            ->leftJoin('BANQUE as b', 'a.IDT_BNK', '=', 'b.COD_BANQUE')
            ->select(
                'a.IDT_MATAG',
                'a.IDT_NOMAG',
                'a.IDT_PRNAG',
                'f.FON_DSG as POSTE_LABEL',
                'a.IDT_AFFECT_GEO',
                'b.LIB_BANQUE as BANK_NAME',
                'a.RIB',
                'a.IDT_DATREC',
                'a.IDT_DATTIT',
                'a.IDT_NB_ENF_IMP',
                'a.IDT_NB_ENF_ALL'
            )
            ->where('a.IDT_MATAG', (int) $idt_matag)
            ->first();

        Log::debug('Fetched raw identity:', [
            'rawIdentity' => $rawIdentity
        ]);

        // ✅ Map identity
        $identity = null;
        if ($rawIdentity) {
            $identity = [
                'IDT_MATAG' => $rawIdentity->idt_matag ?? '',
                'NOM' => $rawIdentity->idt_nomag ?? '',
                'PRENOM' => $rawIdentity->idt_prnag ?? '',
                'POSTE' => $rawIdentity->poste_label ?? '',   // Poste label (dynamic)
                'SERVICE' => $rawIdentity->idt_affect_geo ?? '',
                'BANQUE' => $rawIdentity->bank_name ?? '',
                'RIB' => $rawIdentity->rib ?? '',
                // Optional fields if you want to expose more later
                //'DATE_RECRUTEMENT' => $rawIdentity->idt_datrec ?? '',
                //'DATE_TITULARISATION' => $rawIdentity->idt_dattit ?? '',
                //'NB_ENF_IMP' => $rawIdentity->idt_nb_enf_imp ?? 0,
                //'NB_ENF_ALL' => $rawIdentity->idt_nb_enf_all ?? 0,
            ];
        }

        Log::debug('Mapped identity:', [
            'identity' => $identity
        ]);

        // ✅ Fetch gains and retenues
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
