<?php

namespace App\GraphQL\Queries;

use App\Models\IdTagent;
use Illuminate\Support\Facades\DB;

class FicheIdentiteQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];

        // Fetch the agent from Oracle
        $rawIdentity = IdTagent::where('idt_matag', (int) $idt_matag)->first();

        if (!$rawIdentity) {
            return null;
        }

        // Fetch related data
        $posteLabel = optional(DB::connection('oracle')
            ->table('GRH_OCT.POS')
            ->where('POS_CODE', $rawIdentity->idt_pos_code)
            ->first())->pos_dsg;

        $sousPosteLabel = optional(DB::connection('oracle')
            ->table('GRH_OCT.SOUPOS')
            ->where('SPS_CODE', $rawIdentity->idt_spos_code)
            ->first())->sps_dsg;

        $bankLabel = optional(DB::connection('oracle')
            ->table('GRH_OCT.BANQUE')
            ->where('BNQ_CODE', $rawIdentity->idt_bnk)
            ->first())->bnq_dsg;

        $emploiLabel = optional(DB::connection('oracle')
            ->table('GRH_OCT.EMPLOI_DT')
            ->where('EMP_CODE', $rawIdentity->idt_emp_code)
            ->first())->emp_dsg;

        $fonctionLabel = optional(DB::connection('oracle')
            ->table('GRH_OCT.FONCTION_DT')
            ->where('FON_CODE', $rawIdentity->idt_fon_code)
            ->first())->fon_dsg;

        // Correct gender mapping (Oracle: 1 = Male, 2 = Female)
        $gender = ($rawIdentity->idt_sxage == 1) ? 'M' : 'F';

        // Final response
        return [
            'IDT_MATAG' => $rawIdentity->idt_matag,
            'NOM' => $rawIdentity->idt_nomag,
            'PRENOM' => $rawIdentity->idt_prnag,
            'POSTE' => $posteLabel,
            'SOUS_POSTE' => $sousPosteLabel,
            'SERVICE' => null, // If you want to add later
            'BANQUE' => $bankLabel,
            'RIB' => $rawIdentity->rib,
            'CATEGORIE' => $rawIdentity->idt_categorie,
            'ECHELLE' => $rawIdentity->grp_categ,
            'ECHELON' => $rawIdentity->idt_cho_code,
            'DATE_ECHELON' => $rawIdentity->idt_date_cho,
            'DATE_CATEGORIE' => $rawIdentity->idt_date_cat,
            'DATE_POSTE' => $rawIdentity->idt_date_pos,
            'DATE_SOUS_POSTE' => $rawIdentity->idt_date_spos,
            'CLASSE' => $rawIdentity->idt_classep,
            'DATE_CLASSE' => $rawIdentity->idt_date_classep,
            'SEXE' => $gender,
            'NOMBRE_ENFANTS' => 0, // Not calculated in this query
            'IDENTIFIANT_UNIQUE' => $rawIdentity->idt_matas,
            'EMPLOI' => $emploiLabel,
            'FONCTION' => $fonctionLabel,
        ];
    }
}
