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
    
        // Fetch Conjoint
        $conjoint = DB::connection('oracle')->table('GRH_OCT.CONJOINT')
            ->where('IDT_MATAG', $idt_matag)
            ->first();
    
        // Fetch children with extended info
        $children = DB::connection('oracle')->select("
            SELECT 
                e.ENF_PRN, e.ENF_PRNAR, e.ENF_JFNM, e.ENF_DATNAIS, e.ENF_RANG, e.CON_RANG,
                c.CON_NOM, c.CON_PRN
            FROM GRH_OCT.ENFANT e
            LEFT JOIN GRH_OCT.CONJOINT c ON e.IDT_MATAG = c.IDT_MATAG
            WHERE e.IDT_MATAG = ?", [(string) $rawIdentity->IDTMATAG]);
    
        $children = collect($children)->map(function ($child) {
            return [
                'ENF_PRN' => $child->ENF_PRN,
                'ENF_PRNAR' => $child->ENF_PRNAR,
                'ENF_JFNM' => $child->ENF_JFNM,
                'ENF_DATNAIS' => $child->ENF_DATNAIS,
                'ENF_RANG' => $child->ENF_RANG,
                'CON_RANG' => $child->CON_RANG,
                'CON_NOM' => $child->CON_NOM,
                'CON_PRN' => $child->CON_PRN,
            ];
        })->toArray();
        $children = collect($children)->sortBy(function ($child) {
            return intval($child['ENF_RANG']);
        })->values()->toArray();
        
    
        $posteLabel = optional(DB::connection('oracle')->table('GRH_OCT.POSITION')
    ->where('POS_CODE', $rawIdentity->IDT_POS_CODE)
    ->first())->POS_DSG;

    
        $sousPosteLabel = optional(DB::connection('oracle')->table('GRH_OCT.SOUPOS')
            ->where('SPS_CODE', $rawIdentity->IDT_SPOS_CODE)
            ->first())->SPS_DSG;
    
        $bankLabel = $rawIdentity?->idt_bnk
            ? DB::connection('oracle')->table('GRH_OCT.BANQUE')
                ->where('BNQ_CODE', (string) $rawIdentity->IDT_BNK)
                ->value('BNQ_DSG')
            : null;
    
        $emploiLabel = optional(DB::connection('oracle')->table('GRH_OCT.EMPLOI_DT')
            ->where('EMP_CODE', $rawIdentity->IDT_EMP_CODE)
            ->first())->EMP_DSG;
    
        $fonctionLabel = $rawIdentity?->IDT_FON_CODE
            ? DB::connection('oracle')->table('GRH_OCT.FONCTION_DT')
                ->where('FON_CODE', (string) $rawIdentity->IDT_FON_CODE)
                ->value('FON_DSG')
            : null;
    
        $ufaLabel = $rawIdentity?->UFA
            ? DB::connection('oracle')->table('GRH_OCT.UFA')
                ->where('CODE_UFA', (string) $rawIdentity->UFA)
                ->value('LIB_UFA')
            : null;
    
        $gender = ($rawIdentity->IDT_SXAGE == 1) ? 'M' : 'F';
    
        return [
            'IDT_MATAG' => $rawIdentity->IDT_MATAG,
            'NOM' => $rawIdentity->IDT_NOMAG,
            'PRENOM' => $rawIdentity->IDT_PRNAG,
            'NOMAR' => $rawIdentity->IDT_NOMAGAR,
            'PRENOMAR' => $rawIdentity->IDT_PRNAGAR,
            
        
            // Nouvelles infos ajoutées
            'CIN' => $rawIdentity->IDT_CIN,
            'ADHERENT' => $rawIdentity->LOC_CODE,
            'ADRESSE' => $rawIdentity->IDT_ADRES,
            'DATE_RECRUTEMENT' => $rawIdentity->IDT_DATEREC,
            'DATE_TITULARISATION' => $rawIdentity->IDT_DATTIT,
            'DATE_FONCTION' => $rawIdentity->IDT_DATE_FONCTION,
        
            'POSITION' => $posteLabel,
            'SOUS_POSITION' => $sousPosteLabel,
            'DATE_POSITION' => $rawIdentity->IDT_DATE_POS,
            'DATE_SOUS_POSITION' => $rawIdentity->IDT_DATE_SPOS,
        
            'SERVICE' => null,
            'BANQUE' => $bankLabel,
            'RIB' => $rawIdentity->RIB,
            'CATEGORIE' => $rawIdentity->IDT_CATEGORIE,
            'ECHELLE' => $rawIdentity->GRP_CATEG,
            'ECHELON' => $rawIdentity->IDT_CHO_CODE,
            'DATE_ECHELON' => $rawIdentity->IDT_DATE_CHO,
            'DATE_CATEGORIE' => $rawIdentity->IDT_DATE_CAT,
            'CLASSE' => $rawIdentity->IDT_CLASSEP,
            'DATE_CLASSE' => $rawIdentity->IDT_DATE_CLASSEP,
        
            'SEXE' => $gender,
            'NOMBRE_ENFANTS' => count($children),
            'ENFANTS_LISTE' => $children,
            'CONJOINT' => $conjoint ? [
                'CON_NOM' => $conjoint->CON_NOM,
                'CON_PRN' => $conjoint->CON_PRN,
                'CON_NOMAR' => $conjoint->CON_NOMAR,
                'CON_PRNAR' => $conjoint->CON_PRNAR,
                'CON_DATNAIS' => $conjoint->CON_DATNAIS,
            ] : null,
        
            'IDENTIFIANT_UNIQUE' => $rawIdentity->IDT_MATAS,
            'EMPLOI' => $emploiLabel,
            'FONCTION' => $fonctionLabel,
            'AFFECTATION' => $ufaLabel,
            'REGIME' => $rawIdentity->RGH_TYPE,
            'DATE_NAISSANCE' => $rawIdentity->IDT_DATNAIS,

        ];
        
    }
    
}