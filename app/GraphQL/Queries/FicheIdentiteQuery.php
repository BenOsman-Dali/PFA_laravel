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

        // Cast the results to array and use UPPERCASE keys
        $posteRow = DB::connection('oracle')->table('GRH_OCT.POS')->where('POS_CODE', $rawIdentity->idt_pos_code)->first();
        $posteLabel = $posteRow ? (array) $posteRow['POS_DSG'] ?? null : null;

        $sousPosteRow = DB::connection('oracle')->table('GRH_OCT.SOUPOS')->where('SPS_CODE', $rawIdentity->idt_spos_code)->first();
        $sousPosteLabel = $sousPosteRow ? (array) $sousPosteRow['SPS_DSG'] ?? null : null;

        $bankRow = DB::connection('oracle')->table('GRH_OCT.BANQUE')->where('BNQ_CODE', $rawIdentity->idt_bnk)->first();
        $bankLabel = $bankRow ? (array) $bankRow['BNQ_DSG'] ?? null : null;

        $emploiRow = DB::connection('oracle')->table('GRH_OCT.EMPLOI_DT')->where('EMP_CODE', $rawIdentity->idt_emp_code)->first();
        $emploiLabel = $emploiRow ? (array) $emploiRow['EMP_DSG'] ?? null : null;

        $fonctionRow = DB::connection('oracle')->table('GRH_OCT.FONCTION_DT')->where('FON_CODE', $rawIdentity->idt_fon_code)->first();
        $fonctionLabel = $fonctionRow ? (array) $fonctionRow['FON_DSG'] ?? null : null;

        $gender = ($rawIdentity->idt_sxage == 1) ? 'M' : 'F';

        return [
            'IDT_MATAG' => $rawIdentity->idt_matag,
            'NOM' => $rawIdentity->idt_nomag,
            'PRENOM' => $rawIdentity->idt_prnag,
            'POSTE' => $posteLabel['POS_DSG'] ?? null,
            'SOUS_POSTE' => $sousPosteLabel['SPS_DSG'] ?? null,
            'SERVICE' => null,
            'BANQUE' => $bankLabel['BNQ_DSG'] ?? null,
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
            'EMPLOI' => $emploiLabel['EMP_DSG'] ?? null,
            'FONCTION' => $fonctionLabel['FON_DSG'] ?? null,
        ];
    }
}
