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
            'CATEGORIE' => (string) $rawIdentity->idt_categorie,
            'CLASSE'    => $rawIdentity->idt_classep,
        ] : null;

        // Fetch Main Salary Data from RECAPAIE
        $recap = DB::connection('oracle')
            ->table('GRH_OCT.RECAPAIE')
            ->select(
                'BRUT',
                'MRP_IR',
                'MRP_SALN',
                'CUM_IMPOSABLE',
                'CUM_IMPOT',
                'CNRPS1',
                'CNRPS2',
                'CNRPS3'
            )
            ->where('IDT_MATAG', $idt_matag)
            ->where('ANN_AN', $annee)
            ->first();

        if (!$recap) {
            return null; // No data for this employee this month
        }

        // Prepare special social retenues
        $retenuesSociales = [
            ['RET_CODE' => 1, 'libelle_ar' => 'CNRPS1', 'montant' => (float) $recap->cnrps1],
            ['RET_CODE' => 2, 'libelle_ar' => 'CNRPS2', 'montant' => (float) $recap->cnrps2],
            ['RET_CODE' => 3, 'libelle_ar' => 'CNRPS3', 'montant' => (float) $recap->cnrps3],
        ];

        // Final sums
        $salaireBrut = (float) $recap->brut;
        $netAPayer = (float) $recap->mrp_saln;
        $cumImposable = (float) $recap->cum_imposable;
        $cumIrpp = (float) $recap->cum_impot;

        return [
            'identity' => $identity,
            'gains_fixe' => [],
            'gains_variable' => [],
            'retenues_fixe' => [],
            'retenues_variable' => [],
            'salaire_de_base' => null,
            'prc' => null,
            'salaire_brut' => round($salaireBrut, 3),
            'net_a_payer' => round($netAPayer, 3),
            'cum_imposable' => round($cumImposable, 3),
            'cum_irpp' => round($cumIrpp, 3),
            'retenues_sociales' => $retenuesSociales,
            'capital_deces' => [],
        ];
    }
}
