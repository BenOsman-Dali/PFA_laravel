<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

class TestMvtPaieQuery
{
    public function resolve($root, array $args)
    {
        return DB::connection('oracle')
            ->table('GRH_OCT.MVTPAIE')
            ->select(
                'IDT_MATAG',
                'MOIS_P',    // 👈 Month field
                'ANNEE_P',   // 👈 Year field
                'MVP_DATECH',// 👈 Payment Date
                'MVP_MNT',   // 👈 Amount
                'NUM_PAIE'   // 👈 Pay number maybe useful later
            )
            ->where('IDT_MATAG', $args['idt_matag'])
            ->limit(20) // Get 20 records
            ->get();
    }
}
