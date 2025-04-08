<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NvtCong extends Model
{
    protected $connection = 'oracle'; // Use the Oracle connection
    protected $table = 'GRH_OCT.NVT_CONG'; // Full Oracle table name
    protected $primaryKey = 'IDT_MATAG'; // If this is the PK (we can change it later if needed)
    public $incrementing = false; // If your primary key is NOT auto-increment
    public $timestamps = false; // Oracle table probably does NOT have Laravel timestamps
}
