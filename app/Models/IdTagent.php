<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdTagent extends Model
{
    protected $connection = 'oracle'; // Oracle connection
    protected $table = 'IDTAGENT';     // Table name
    protected $primaryKey = 'IDT_MATAG';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'IDT_MATAG',
        'IDT_NOMAG',
        'IDT_PRNAG',
        'IDT_NOMAGAR',
        'IDT_PRNAGAR',
        'IDT_POS_CODE',
        'IDT_SPOS_CODE',
        'IDT_BNK',
        'RIB',
        'IDT_CATEGORIE',
        'GRP_CATEG',
        'IDT_CHO_CODE',
        'IDT_DATE_CHO',
        'IDT_DATE_CAT',
        'IDT_DATE_POS',
        'IDT_DATE_SPOS',
        'IDT_CLASSEP',
        'IDT_DATE_CLASSEP',
        'IDT_SXAGE',
        'IDT_MATAS',
        'IDT_EMP_CODE',
        'IDT_FON_CODE'
    ];

    // Important: Cast IDT_MATAG to string to avoid issues
    protected $casts = [
        'IDT_MATAG' => 'string',
    ];
}
