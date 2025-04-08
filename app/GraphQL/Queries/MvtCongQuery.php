<?php

namespace App\GraphQL\Queries;

use App\Models\MvtCong;

class MvtCongQuery
{
    public function resolve($_, array $args)
    {
        return MvtCong::where('idt_matag', $args['matricule'])
            ->orderBy('mvc_datdeb', 'desc')
            ->get();
    }
}
