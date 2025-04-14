<?php

namespace App\GraphQL\Queries;

use App\Models\IdTagent;
use Illuminate\Support\Facades\DB;

class FicheIdentiteQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];

        $rawIdentity = IdTagent::where('idt_matag', (int) $idt_matag)->first();

        if (!$rawIdentity) {
            return null;
        }

        // Use optional to avoid errors if no matching data
        $posteLabel = optional(DB::connection('oracle')->table('GRH_OCT.POS')
            ->where('POS_CODE', $rawIdentity->idt_pos_code)
            ->first())->pos_dsg; // <--- lowercase pos_dsg because Oracle returns lowercase keys by default
        
        $sousPosteLabel = optional(DB::connection('oracle')->table('GRH_OCT.SOUPOS')
            ->where('SPS_CODE', $rawIdentity->idt_spos_code)
            ->first())->sps_dsg; // <--- lowercase sps_dsg
            $bankLabel = $rawIdentity?->IDT_BNK 
            ? DB::connection('oracle')->table('GRH_OCT.BANQUE')
                ->where('BNQ_CODE', $rawIdentity->IDT_BNK)
                ->value('BNQ_DSG')
            : null;

        $emploiLabel = optional(DB::connection('oracle')->table('GRH_OCT.EMPLOI_DT')
            ->where('EMP_CODE', $rawIdentity->idt_emp_code)
            ->first())->emp_dsg; // <--- lowercase emp_dsg

            $fonctionLabel = $rawIdentity?->IDT_FON_CODE 
            ? DB::connection('oracle')->table('GRH_OCT.FONCTION_DT')
                ->where('FON_CODE', $rawIdentity->IDT_FON_CODE)
                ->value('FON_DSG')
            : null;

        $gender = ($rawIdentity->idt_sxage == 1) ? 'M' : 'F';

        return [
            'IDT_MATAG' => $rawIdentity->idt_matag,
            'NOM' => $rawIdentity->idt_nomag,
            'PRENOM' => $rawIdentity->idt_prnag,
            'POSTE' => $posteLabel,  // May stay null
            'SOUS_POSTE' => $sousPosteLabel,
            'SERVICE' => null,
            'BANQUE' => $bankLabel,  // Should now return "U.B.C.I"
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
            'NOMBRE_ENFANTS' => 0,
            'IDENTIFIANT_UNIQUE' => $rawIdentity->idt_matas,
            'EMPLOI' => $emploiLabel,
            'FONCTION' => $fonctionLabel, // Should now return "SOUS-DIRECTEUR"
        ];
    }
}
