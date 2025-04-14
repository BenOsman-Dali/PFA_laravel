<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdTagent extends Model
{
    protected $connection = 'oracle'; // Connection to Oracle DB
    protected $table = 'IDTAGENT';    // Only the table name, no schema here
    protected $primaryKey = 'IDT_MATAG'; // Primary key
    public $incrementing = false;     // No auto-increment
    public $timestamps = false;       // No timestamps (created_at, updated_at)

    // Here the fields you want to allow mass assignment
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

    // Very important: Eloquent uses lowercase attributes!
    protected $casts = [
        'IDT_MATAG' => 'string', // To avoid integer/leading zero problems
    ];

    public function getIdtBnkAttribute()
{
    return $this->attributes['IDT_BNK'];
}

public function getIdtFonCodeAttribute()
{
    return $this->attributes['IDT_FON_CODE'];
}

}
