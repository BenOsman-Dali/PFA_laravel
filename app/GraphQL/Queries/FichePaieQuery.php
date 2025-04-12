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

        Log::debug('Received arguments:', compact('idt_matag', 'annee', 'mois'));

        // Fetch Identity from IMPRESSION_PAIE_MOIS
        $rawIdentity = DB::connection('oracle')
            ->table('GRH_OCT.IMPRESSION_PAIE_MOIS')
            ->where('IDT_MATAG', $idt_matag)
            ->where('ANNEE', $annee)
            ->where('MOIS', $mois)
            ->first();

        if (!$rawIdentity) {
            return null; // Return null if no data found
        }

        $identity = [
            'IDT_MATAG' => (string) $rawIdentity->idt_matag,
            'NOM'       => $rawIdentity->idt_nomag,
            'PRENOM'    => $rawIdentity->idt_prnag,
            'POSTE'     => null, // Not available directly, optional: you can lookup Poste later
            'SERVICE'   => $rawIdentity->idt_affect_geo,
            'BANQUE'    => null, // Same if you want to fetch banque name from another table
            'RIB'       => $rawIdentity->rib,
            'CATEGORIE' => (string) $rawIdentity->idt_categorie,
            'CLASSE'    => $rawIdentity->idt_classep,
        ];

        // Fetch Financial Data from RECAPAIE
        $recap = DB::connection('oracle')
            ->table('GRH_OCT.RECAPAIE')
            ->where('IDT_MATAG', $idt_matag)
            ->where('ANN_AN', $annee)
            ->first();

        // Fetch gains & retenues from MVTPAIE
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

        $gains = $records->filter(fn($r) => $r->sens == 1 || $r->sens == 2)->values();
        $retenues = $records->filter(fn($r) => $r->sens == -1)->values();

        $salaireDeBase = $gains->firstWhere('ind_dsg', 'like', '%Salaire de Base%');
        $prc = $gains->firstWhere('ind_dsg', 'like', '%P.R.C%');

        // RETENUES SOCIALES from GSTK
        $retenuesSociales = DB::connection('oracle')
            ->table('GSTK.RETPAT as p')
            ->join('GSTK.RETENUE as r', 'p.RET_CODE', '=', 'r.RET_CODE')
            ->select('p.RET_CODE', 'r.RET_DSGAR as libelle_ar', 'p.RTP_MNT as montant')
            ->where('p.RTP_ANNEE', $annee)
            ->where('p.RTP_MOIS', $mois)
            ->where('p.CLI_CNRPS', $idt_matag)
            ->get();

        // CAPITAL DECÈS from GSTK
        $capitalDeces = DB::connection('oracle')
            ->table('GSTK.DET_PRIME')
            ->select('LIBELLE', 'CAPITAL', 'TAUX_A', 'MNT_PRIME')
            ->where(function ($query) {
                $query->where('LIBELLE', 'like', '%CAPITAL%')
                      ->orWhere('LIBELLE', 'like', '%DÉCÈS%');
            })
            ->get();

        return [
            'identity' => $identity,
            'gains_fixe' => $gains->filter(fn($r) => $r->tp_paie == 1)->values(),
            'gains_variable' => $gains->filter(fn($r) => $r->tp_paie != 1)->values(),
            'retenues_fixe' => $retenues->filter(fn($r) => $r->tp_paie == 1)->values(),
            'retenues_variable' => $retenues->filter(fn($r) => $r->tp_paie != 1)->values(),
            'salaire_de_base' => $salaireDeBase,
            'prc' => $prc,
            'salaire_brut' => (float) ($recap->mrp_salbr ?? 0),
            'net_a_payer' => (float) ($recap->mrp_saln ?? 0),
            'cum_imposable' => (float) ($recap->cum_imposable ?? 0),
            'cum_irpp' => (float) ($recap->cum_impot ?? 0),
            'retenues_sociales' => $retenuesSociales,
            'capital_deces' => $capitalDeces,
        ];
    }
}
