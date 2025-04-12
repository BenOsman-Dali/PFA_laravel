<?php

namespace App\GraphQL\Queries;

use App\Models\MvtCong;

class MvtCongQuery
{
    public function resolve($_, array $args)
    {
        // Get the MvtCong records for the given matricule
        $mvtCongs = MvtCong::where('idt_matag', $args['matricule'])
            ->orderBy('mvc_datdeb', 'desc')
            ->get();

        // Map through each MvtCong and add the certificats URL if applicable
        $mvtCongs->each(function ($mvtCong) {
            // If MvtCong is related to Conge, you can add the certificat_url
            if ($mvtCong->conge) {
                $mvtCong->certificat_url = asset('storage/' . $mvtCong->conge->certificat);
            }
        });

        return $mvtCongs;
    }
}
