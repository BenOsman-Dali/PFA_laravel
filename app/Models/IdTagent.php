<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdTagent extends Model
{
    protected $connection = 'oracle'; // OK
    protected $table = 'IDTAGENT';    // REMOVE GRH_OCT. (this is schema, not table)
    protected $primaryKey = 'IDT_MATAG';
    public $incrementing = false;
    public $timestamps = false; // Add this for Oracle tables (you don't have created_at/updated_at)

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
    
}
