<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\Log;
use App\Models\IdTagent;
use Illuminate\Support\Facades\DB;

class FichePaieQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];
        $annee = $args['annee'];
        $mois = $args['mois'];

        Log::debug('Received arguments:', compact('idt_matag', 'annee', 'mois'));

        // Fetch Identity
        $rawIdentity = IdTagent::select(
            'IDT_MATAG', 
            'IDT_NOMAG', 
            'IDT_PRNAG', 
            'IDT_FON_CODE', 
            'IDT_AFFECT_GEO', 
            'IDT_BNK', 
            'RIB',
            'IDT_CATEGORIE', 
            'IDT_ECH', 
            'IDT_CLASSEP'
        )->where('IDT_MATAG', (int) $idt_matag)->first();
        

        $posteLabel = $rawIdentity?->idt_fon_code ? DB::connection('oracle')->table('GRH_OCT.FONCTION')
            ->where('FON_CODE', $rawIdentity->idt_fon_code)->value('FON_DSG') : null;

        $bankLabel = $rawIdentity?->idt_bnk ? DB::connection('oracle')->table('GRH_OCT.BANQUE')
            ->where('BNQ_CODE', $rawIdentity->idt_bnk)->value('BNQ_DSG') : null;

            $identity = $rawIdentity ? [
                'IDT_MATAG' => $rawIdentity->idt_matag,
                'NOM'       => $rawIdentity->idt_nomag,
                'PRENOM'    => $rawIdentity->idt_prnag,
                'POSTE'     => $posteLabel,
                'SERVICE'   => $rawIdentity->idt_affect_geo,
                'BANQUE'    => $bankLabel,
                'RIB'       => $rawIdentity->rib,
                'CATEGORIE' => $rawIdentity->idt_categorie,
                'ECHELON'   => $rawIdentity->idt_ech,
                'CLASSE'    => $rawIdentity->idt_classep,
            ] : null;
            

        // Fetch Gains and Retenues (MVTPAIE)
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

        // Split Fixe/Variable
        $gainsFixe = $gains->filter(fn($r) => $r->tp_paie == 1)->values();
        $gainsVariable = $gains->filter(fn($r) => $r->tp_paie != 1)->values();

        $retenuesFixe = $retenues->filter(fn($r) => $r->tp_paie == 1)->values();
        $retenuesVariable = $retenues->filter(fn($r) => $r->tp_paie != 1)->values();

        // Special Matching Salaire de Base & PRC
        $salaireDeBase = $gains->firstWhere('ind_dsg', 'like', 'Salaire de Base%');
        $prc = $gains->firstWhere('ind_dsg', 'like', '%P.R.C%');

        // CUMULS
        $paieMois = DB::connection('oracle')->table('GRH_OCT.PAIE_MOIS')
            ->select('CUM_IMPOSABLE', 'CUM_IRPP')
            ->where('IDT_MATAG', $idt_matag)
            ->where('ANNEE', $annee)
            ->where('MOIS', $mois)
            ->first();

        // RETENUES SOCIALES
        $retenuesSociales = DB::connection('oracle')
            ->table('GRH_OCT.RETPAT as p')
            ->join('RETENUE as r', 'p.RET_CODE', '=', 'r.RET_CODE')
            ->select('p.RET_CODE', 'r.RET_DSGAR as libelle_ar', 'p.RTP_MNT as montant')
            ->where('p.RTP_ANNEE', $annee)
            ->where('p.RTP_MOIS', $mois)
            ->where('p.CLI_CNRPS', $idt_matag)
            ->get();

        // CAPITAL DECÈS
        $capitalDeces = DB::connection('oracle')
            ->table('GRH_OCT.DET_PRIME')
            ->select('LIBELLE', 'CAPITAL', 'TAUX_A', 'MNT_PRIME')
            ->where(function ($query) {
                $query->where('LIBELLE', 'like', '%CAPITAL%')
                      ->orWhere('LIBELLE', 'like', '%DÉCÈS%');
            })
            ->get();

        // Final sums
        $salaireBrut = $gains->sum('mvp_mnt');
        $totalRetenues = $retenues->sum('mvp_mnt') + $retenuesSociales->sum('montant') + $capitalDeces->sum('MNT_PRIME');
        $netAPayer = $salaireBrut - $totalRetenues;

        return [
            'identity' => $identity,
            'gains_fixe' => $gainsFixe,
            'gains_variable' => $gainsVariable,
            'retenues_fixe' => $retenuesFixe,
            'retenues_variable' => $retenuesVariable,
            'salaire_de_base' => $salaireDeBase,
            'prc' => $prc,
            'salaire_brut' => round($salaireBrut, 3),
            'net_a_payer' => round($netAPayer, 3),
            'cum_imposable' => round($paieMois?->cum_imposable ?? 0, 3),
            'cum_irpp' => round($paieMois?->cum_irpp ?? 0, 3),
            'retenues_sociales' => $retenuesSociales,
            'capital_deces' => $capitalDeces,
        ];
    }
}
