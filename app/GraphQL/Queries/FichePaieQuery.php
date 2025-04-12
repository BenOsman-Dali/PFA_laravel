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

        Log::debug('Received arguments:', [
            'idt_matag' => $idt_matag,
            'annee' => $annee,
            'mois' => $mois
        ]);

        // Fetch identity
        $rawIdentity = IdTagent::select(
                'IDT_MATAG',
                'IDT_NOMAG',
                'IDT_PRNAG',
                'IDT_FON_CODE',
                'IDT_AFFECT_GEO',
                'IDT_BNK',
                'RIB'
            )
            ->where('IDT_MATAG', (int) $idt_matag)
            ->first();

        Log::debug('Fetched raw identity:', [
            'rawIdentity' => $rawIdentity
        ]);

        $identity = null;
        if ($rawIdentity) {
            // Fetch POSTE label
            $posteLabel = null;
            if ($rawIdentity->idt_fon_code) {
                $posteLabel = DB::connection('oracle')
                    ->table('GRH_OCT.FONCTION')
                    ->where('FON_CODE', $rawIdentity->idt_fon_code)
                    ->value('FON_DSG');
            }

            // Fetch BANQUE label
            $bankLabel = null;
            if ($rawIdentity->idt_bnk) {
                $bankLabel = DB::connection('oracle')
                    ->table('GRH_OCT.BANQUE')
                    ->where('BNQ_CODE', $rawIdentity->idt_bnk)
                    ->value('BNQ_DSG');
            }

            $identity = [
                'IDT_MATAG' => $rawIdentity->idt_matag ?? '',
                'NOM'       => $rawIdentity->idt_nomag ?? '',
                'PRENOM'    => $rawIdentity->idt_prnag ?? '',
                'POSTE'     => $posteLabel ?? '',
                'SERVICE'   => $rawIdentity->idt_affect_geo ?? '',
                'BANQUE'    => $bankLabel ?? '',
                'RIB'       => $rawIdentity->rib ?? '',
            ];
        }

        Log::debug('Mapped identity:', [
            'identity' => $identity
        ]);

        // Fetch gains and retenues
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

        Log::debug('Fetched records:', [
            'records' => $records
        ]);

        $gains = $records->filter(fn($item) => $item->sens == 1 || $item->sens == 2)->values();
        $retenues = $records->filter(fn($item) => $item->sens == -1)->values();

        $salaireBrut = $gains->sum('mvp_mnt');
        $totalRetenues = $retenues->sum('mvp_mnt');
        $netAPayer = $salaireBrut - $totalRetenues;

        // Fetch CUM_IMPOSABLE and CUM_IRPP
        $paieMois = DB::connection('oracle')
            ->table('GRH_OCT.PAIE_MOIS')
            ->select('CUM_IMPOSABLE', 'CUM_IRPP')
            ->where('IDT_MATAG', $idt_matag)
            ->where('ANNEE', $annee)
            ->where('MOIS', $mois)
            ->first();

        $cumImposable = $paieMois?->cum_imposable ?? 0;
        $cumIrpp = $paieMois?->cum_irpp ?? 0;

        Log::debug('Fetched CUM_IMPOSABLE and CUM_IRPP:', [
            'cum_imposable' => $cumImposable,
            'cum_irpp' => $cumIrpp
        ]);

        return [
            'identity' => $identity,
            'gains' => $gains,
            'retenues' => $retenues,
            'salaire_brut' => round($salaireBrut, 3),
            'net_a_payer' => round($netAPayer, 3),
            'cum_imposable' => round($cumImposable, 3),
            'cum_irpp' => round($cumIrpp, 3),
        ];
    }
}
