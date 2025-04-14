<?php

namespace App\GraphQL\Queries;

use App\Models\IdTagent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FicheIdentiteQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];

        $rawIdentity = IdTagent::where('IDT_MATAG', (int) $idt_matag)->first();

        if (!$rawIdentity) {
            Log::error('Agent not found for idt_matag', ['idt_matag' => $idt_matag]);
            return null;
        }

        // Log raw fields from Oracle
        Log::debug('Fetched raw agent fields', [
            'IDT_BNK' => $rawIdentity->IDT_BNK,
            'IDT_FON_CODE' => $rawIdentity->IDT_FON_CODE,
            'IDT_POS_CODE' => $rawIdentity->IDT_POS_CODE,
            'IDT_SPOS_CODE' => $rawIdentity->IDT_SPOS_CODE,
        ]);

        // Fetch Poste
        $posteLabel = optional(DB::connection('oracle')->table('GRH_OCT.POS')
            ->where('POS_CODE', $rawIdentity->IDT_POS_CODE)
            ->first())->POS_DSG;

        // Fetch Sous-Poste
        $sousPosteLabel = optional(DB::connection('oracle')->table('GRH_OCT.SOUPOS')
            ->where('SPS_CODE', $rawIdentity->IDT_SPOS_CODE)
            ->first())->SPS_DSG;

        // Fetch Banque
        $bankLabel = $rawIdentity?->IDT_BNK
            ? DB::connection('oracle')->table('GRH_OCT.BANQUE')
                ->where('BNQ_CODE', $rawIdentity->IDT_BNK)
                ->value('BNQ_DSG')
            : null;
        Log::debug('Fetched bank label', ['bankLabel' => $bankLabel]);

        // Fetch Emploi
        $emploiLabel = optional(DB::connection('oracle')->table('GRH_OCT.EMPLOI_DT')
            ->where('EMP_CODE', $rawIdentity->IDT_EMP_CODE)
            ->first())->EMP_DSG;

        // Fetch Fonction
        $fonctionLabel = $rawIdentity?->IDT_FON_CODE
            ? DB::connection('oracle')->table('GRH_OCT.FONCTION_DT')
                ->where('FON_CODE', $rawIdentity->IDT_FON_CODE)
                ->value('FON_DSG')
            : null;
        Log::debug('Fetched fonction label', ['fonctionLabel' => $fonctionLabel]);

        // Gender
        $gender = ($rawIdentity->IDT_SXAGE == 1) ? 'M' : 'F';

        return [
            'IDT_MATAG' => $rawIdentity->IDT_MATAG,
            'NOM' => $rawIdentity->IDT_NOMAG,
            'PRENOM' => $rawIdentity->IDT_PRNAG,
            'POSTE' => $posteLabel,
            'SOUS_POSTE' => $sousPosteLabel,
            'SERVICE' => null,
            'BANQUE' => $bankLabel,
            'RIB' => $rawIdentity->RIB,
            'CATEGORIE' => $rawIdentity->IDT_CATEGORIE,
            'ECHELLE' => $rawIdentity->GRP_CATEG,
            'ECHELON' => $rawIdentity->IDT_CHO_CODE,
            'DATE_ECHELON' => $rawIdentity->IDT_DATE_CHO,
            'DATE_CATEGORIE' => $rawIdentity->IDT_DATE_CAT,
            'DATE_POSTE' => $rawIdentity->IDT_DATE_POS,
            'DATE_SOUS_POSTE' => $rawIdentity->IDT_DATE_SPOS,
            'CLASSE' => $rawIdentity->IDT_CLASSEP,
            'DATE_CLASSE' => $rawIdentity->IDT_DATE_CLASSEP,
            'SEXE' => $gender,
            'NOMBRE_ENFANTS' => 0,
            'IDENTIFIANT_UNIQUE' => $rawIdentity->IDT_MATAS,
            'EMPLOI' => $emploiLabel,
            'FONCTION' => $fonctionLabel,
        ];
    }
}
