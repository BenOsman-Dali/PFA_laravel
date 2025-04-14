<?php

namespace App\GraphQL\Queries;

use App\Models\IdTagent;
use Illuminate\Support\Facades\DB;

class FicheIdentiteQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];

        $rawIdentity = IdTagent::where('IDT_MATAG', (int) $idt_matag)->first();

        if (!$rawIdentity) {
            return null;
        }

        $posteLabel = optional(DB::connection('oracle')->table('GRH_OCT.POS')->where('POS_CODE', $rawIdentity->IDT_POS_CODE)->first())->POS_DSG;
        $sousPosteLabel = optional(DB::connection('oracle')->table('GRH_OCT.SOUPOS')->where('SPS_CODE', $rawIdentity->IDT_SPOS_CODE)->first())->SPS_DSG;
        $bankLabel = optional(DB::connection('oracle')->table('GRH_OCT.BANQUE')->where('BNQ_CODE', $rawIdentity->IDT_BNK)->first())->BNQ_DSG;
        $emploiLabel = optional(DB::connection('oracle')->table('GRH_OCT.EMPLOI_DT')->where('EMP_CODE', $rawIdentity->IDT_EMP_CODE)->first())->EMP_DSG;
        $fonctionLabel = optional(DB::connection('oracle')->table('GRH_OCT.FONCTION_DT')->where('FON_CODE', $rawIdentity->IDT_FON_CODE)->first())->FON_DSG;

        $gender = ($rawIdentity->IDT_SXAGE == 1) ? 'M' : 'F';

        return [
            'IDT_MATAG' => $rawIdentity->IDT_MATAG,
            'NOM' => $rawIdentity->IDT_NOMAG,
            'PRENOM' => $rawIdentity->IDT_PRNAG,
            'POSTE' => $posteLabel,
            'SOUS_POSTE' => $sousPosteLabel,
            'SERVICE' => null, // Optional if you have a service field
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
            'NOMBRE_ENFANTS' => 0, // We will not calculate enfants here
            'IDENTIFIANT_UNIQUE' => $rawIdentity->IDT_MATAS,
            'EMPLOI' => $emploiLabel,
            'FONCTION' => $fonctionLabel,
        ];
    }
}
