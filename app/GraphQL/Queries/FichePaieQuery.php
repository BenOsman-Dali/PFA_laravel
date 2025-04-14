<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;
use App\Models\IdTagent;

class FichePaieQuery
{
    public function resolve($root, array $args)
    {
        $idt_matag = $args['idt_matag'];
        $annee = $args['annee'];
        $mois = $args['mois'];

        // 🚀 Correct Fetch Identity
        $rawIdentity = DB::connection('oracle')->table('GRH_OCT.IDTAGENT')
            ->select(
                'IDT_MATAG', 'IDT_NOMAG', 'IDT_PRNAG', 'IDT_FON_CODE', 
                'IDT_POS_CODE', 'IDT_SPOS_CODE', 'IDT_BNK', 'RIB', 
                'IDT_CATEGORIE', 'GRP_CATEG', 'IDT_CHO_CODE', 'IDT_DATE_CHO',
                'IDT_DATE_CAT', 'IDT_DATE_POS', 'IDT_DATE_SPOS', 'IDT_CLASSEP',
                'IDT_DATE_CLASSEP', 'IDT_SXAGE', 'IDT_MATAS', 'IDT_EMP_CODE'
            )
            ->where('IDT_MATAG', (int) $idt_matag)
            ->first();

        if (!$rawIdentity) {
            return null;
        }

        // 🚀 Joins to get labels
        $posteLabel = $rawIdentity->IDT_POS_CODE 
            ? DB::connection('oracle')->table('GRH_OCT.POS')
                ->where('POS_CODE', $rawIdentity->IDT_POS_CODE)
                ->value('POS_DSG')
            : null;

        $sousPosteLabel = $rawIdentity->IDT_SPOS_CODE
            ? DB::connection('oracle')->table('GRH_OCT.SOUPOS')
                ->where('SPOS_CODE', $rawIdentity->IDT_SPOS_CODE)
                ->value('SPOS_DSG')
            : null;

        $bankLabel = $rawIdentity->IDT_BNK
            ? DB::connection('oracle')->table('GRH_OCT.BANQUE')
                ->where('BNQ_CODE', $rawIdentity->IDT_BNK)
                ->value('BNQ_DSG')
            : null;

        $emploiLabel = $rawIdentity->IDT_EMP_CODE
            ? DB::connection('oracle')->table('GRH_OCT.EMPLOI_DT')
                ->where('EMP_CODE', $rawIdentity->IDT_EMP_CODE)
                ->value('EMP_DSG')
            : null;

        $fonctionLabel = $rawIdentity->IDT_FON_CODE
            ? DB::connection('oracle')->table('GRH_OCT.FONCTION_DT')
                ->where('FON_CODE', $rawIdentity->IDT_FON_CODE)
                ->value('FON_DSG')
            : null;

        // 🚀 Correct Gender Mapping
        $gender = null;
        if ($rawIdentity->IDT_SXAGE !== null) {
            if ($rawIdentity->IDT_SXAGE == 1) {
                $gender = 'M';  // Male
            } elseif ($rawIdentity->IDT_SXAGE == 0) {
                $gender = 'F';  // Female
            }
        }

        // 🚀 Correct Fetch Nombre d’Enfants
        $nbrEnfants = DB::connection('oracle')
            ->table('GRH_OCT.PAIE_MOIS')
            ->where('IDT_MATAG', $idt_matag)
            ->where('ANNEE', $annee)
            ->where('NMM_CODE', $mois)
            ->value('NBR_ENF_ALLOC') ?? 0;

        // 🚀 Fetch Salary Data (Gains and Retenues)
        $salaryData = DB::connection('oracle')
            ->table('GRH_OCT.MVTPAIE as m')
            ->join('GRH_OCT.INDEM as i', 'm.IND_CODE', '=', 'i.IND_CODE')
            ->select(
                'm.IND_CODE as ind_code',
                'i.IND_DSG as ind_dsg',
                'm.MVP_MNT as mvp_mnt',
                'm.SENS as sens',
                'i.IND_TYPE as ind_type'
            )
            ->where('m.IDT_MATAG', $idt_matag)
            ->where('m.ANN_AN', $annee)
            ->where('m.NMM_CODE', $mois)
            ->whereNotNull('m.MVP_MNT')
            ->get();

        $gains_fixe = $salaryData->filter(fn($r) => $r->sens == 1 && $r->ind_type == 0)->values();
        $gains_variable = $salaryData->filter(fn($r) => $r->sens == 1 && $r->ind_type == 1)->values();
        $retenues_fixe = $salaryData->filter(fn($r) => $r->sens == 2 && $r->ind_type == 0)->values();
        $retenues_variable = $salaryData->filter(fn($r) => $r->sens == 2 && $r->ind_type == 1)->values();

        $salaire_brut = optional($salaryData->firstWhere('ind_code', 99999))->mvp_mnt ?? 0;
        $net_a_payer = optional($salaryData->firstWhere('ind_code', 999999))->mvp_mnt ?? 0;

        return [
            'identity' => [
                'IDT_MATAG' => $rawIdentity->IDT_MATAG,
                'NOM' => $rawIdentity->IDT_NOMAG,
                'PRENOM' => $rawIdentity->IDT_PRNAG,
                'POSTE' => $posteLabel,
                'SOUS_POSTE' => $sousPosteLabel,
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
                'NOMBRE_ENFANTS' => $nbrEnfants,
                'IDENTIFIANT_UNIQUE' => $rawIdentity->IDT_MATAS,
                'EMPLOI' => $emploiLabel,
                'FONCTION' => $fonctionLabel,
            ],
            'gains_fixe' => $gains_fixe,
            'gains_variable' => $gains_variable,
            'retenues_fixe' => $retenues_fixe,
            'retenues_variable' => $retenues_variable,
            'salaire_brut' => $salaire_brut,
            'net_a_payer' => $net_a_payer,
        ];
    }
}
