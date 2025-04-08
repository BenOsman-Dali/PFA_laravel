<?php

namespace App\GraphQL\Queries;

use Illuminate\Support\Facades\DB;

class DroitCongeQuery
{
    /**
     * Retrieve DroitConge records from the Oracle database by IDT_MATAG.
     *
     * @param mixed $root
     * @param array $args
     * @return array
     */
    public function resolve($root, array $args)
    {
        // Ensure the args contain the necessary parameters
        if (!isset($args['idt_matag'])) {
            throw new \Exception('Missing required parameter: idt_matag');
        }

        // Fetch specific fields from the DroitConge table in the Oracle database
        $droitCongeRecords = DB::connection('oracle')->table('GRH_OCT.DROIT_CONGE') // Adjust table name as necessary
            ->where('IDT_MATAG', $args['idt_matag'])
            ->get();
        
        // Prepare an array to hold formatted DroitConge records
        $formattedDroitConge = [];

        // Loop through each record and format the data to match your schema
        foreach ($droitCongeRecords as $record) {
            $formattedDroitConge[] = [
                'ann_an' => $record->ann_an,
                'idt_matag' => $record->idt_matag,
                'dcg_mois' => $record->dcg_mois,
                'dcg_droit' => $record->dcg_droit,
                'dcg_pris' => $record->dcg_pris,
                'dcg_valide' => $record->dcg_valide,
                'util' => $record->util,
                'op' => $record->op,
                'datop' => $record->datop,
                'rest_div' => $record->rest_div,
                'cum_abs' => $record->cum_abs,
                'tp' => $record->tp,
                'dt_fin' => $record->dt_fin,
            ];
        }
        
        return $formattedDroitConge; // Return the formatted records
    }
}