<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdTagent extends Model
{
    protected $connection = 'oracle'; // Connection to Oracle DB
    protected $table = 'GRH_OCT.IDTAGENT';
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
        'IDT_FON_CODE',
        'IDT_CIN',
        'IDT_ADHERENT',
        'IDT_ADRES',
        'IDT_DATREC',
        'IDT_DATTIT',
        'IDT_DATE_FON',
        'RGH_TYPE',
        'IDT_DATNAIS',
        'UFA',

    ];

    // Very important: Eloquent uses lowercase attributes!
    protected $casts = [
        'IDT_MATAG' => 'string', // To avoid integer/leading zero problems
    ];

    protected $guarded = []; // allow all attributes

    public function getAttribute($key)
    {
        // Try normal (lowercase)
        if (array_key_exists($key, $this->attributes)) {
            return parent::getAttribute($key);
        }
    
        // Try UPPERCASE (Oracle returns uppercase fields sometimes)
        if (array_key_exists(strtoupper($key), $this->attributes)) {
            return $this->attributes[strtoupper($key)];
        }
    
        return parent::getAttribute($key);
    }
    

}
