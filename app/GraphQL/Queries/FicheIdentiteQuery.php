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

        // Find agent
        $rawIdentity = IdTagent::where('idt_matag', (int) $idt_matag)->first();

        if (!$rawIdentity) {
            Log::error('Agent not found for idt_matag: ' . $idt_matag);
            return null;
        }

        // Log important fields before fetching
        Log::debug('Agent fields', [
            'idt_bnk' => $rawIdentity->idt_bnk,
            'idt_fon_code' => $rawIdentity->idt_fon_code,
            'idt_pos_code' => $rawIdentity->idt_pos_code,
            'idt_spos_code' => $rawIdentity->idt_spos_code,
        ]);

        // Fetch labels
        $posteLabel = optional(DB::connection('oracle')->table('GRH_OCT.POS')
            ->where('POS_CODE', $rawIdentity->idt_pos_code)
            ->first())->pos_dsg;

        $sousPosteLabel = optional(DB::connection('oracle')->table('GRH_OCT.SOUPOS')
            ->where('SPS_CODE', $rawIdentity->idt_spos_code)
            ->first())->sps_dsg;

        // Fetch Banque correctly (with BNQ_DSG, uppercase)
        $bankLabel = $rawIdentity?->idt_bnk
        ? DB::connection('oracle')->table('GRH_OCT.BANQUE')
            ->where('BNQ_CODE', (string) $rawIdentity->idt_bnk) // 👈 force cast to string
            ->value('BNQ_DSG')
        : null;
    

        // Log result banque
        Log::debug('Fetched bank label', ['bankLabel' => $bankLabel]);

        $emploiLabel = optional(DB::connection('oracle')->table('GRH_OCT.EMPLOI_DT')
            ->where('EMP_CODE', $rawIdentity->idt_emp_code)
            ->first())->emp_dsg;

        // Fetch Fonction correctly (with FON_DSG, uppercase)
        $fonctionLabel = $rawIdentity?->idt_fon_code
        ? DB::connection('oracle')->table('GRH_OCT.FONCTION_DT')
            ->where('FON_CODE', (string) $rawIdentity->idt_fon_code) // 👈 force cast to string
            ->value('FON_DSG')
        : null;
    

        // Log result fonction
        Log::debug('Fetched fonction label', ['fonctionLabel' => $fonctionLabel]);
        // Log full raw agent object
Log::debug('Raw Agent Identity Object:', (array) $rawIdentity);

// Log each field separately
Log::debug('IDT_MATAG:', [$rawIdentity?->idt_matag]);
Log::debug('IDT_BNK:', [$rawIdentity?->IDT_BNK]);
Log::debug('idt_bnk:', [$rawIdentity?->idt_bnk]);
Log::debug('IDT_FON_CODE:', [$rawIdentity?->IDT_FON_CODE]);
Log::debug('idt_fon_code:', [$rawIdentity?->idt_fon_code]);

// Log attributes array manually
Log::debug('Attributes array:', $rawIdentity?->getAttributes() ?? []);


        $gender = ($rawIdentity->idt_sxage == 1) ? 'M' : 'F';

        return [
            'IDT_MATAG' => $rawIdentity->idt_matag,
            'NOM' => $rawIdentity->idt_nomag,
            'PRENOM' => $rawIdentity->idt_prnag,
            'POSTE' => $posteLabel,
            'SOUS_POSTE' => $sousPosteLabel,
            'SERVICE' => null,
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
            'NOMBRE_ENFANTS' => 0,
            'IDENTIFIANT_UNIQUE' => $rawIdentity->idt_matas,
            'EMPLOI' => $emploiLabel,
            'FONCTION' => $fonctionLabel,
        ];
    }
}
