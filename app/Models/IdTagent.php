<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdTagent extends Model
{
    protected $connection = 'oracle'; // Specify the connection to Oracle
    protected $table = 'GRH_OCT.IDTAGENT'; // Table name in Oracle
    protected $primaryKey = 'IDT_MATAG'; // Adjust based on your primary key, if needed
    public $incrementing = false; // If the primary key is not auto-incremented

    // Define the fields you want to access
    protected $fillable = [
        'IDT_MATAG',
        'IDT_NOMAG',
        'IDT_PRNAG',
        'IDT_NOMAGAR',
        'IDT_PRNAGAR',
    ];

    // Optionally, if necessary, you can define casts for the fields
    protected $casts = [
        'IDT_MATAG' => 'string',
        'IDT_NOMAG' => 'string',
        'IDT_PRNAG' => 'string',
        'IDT_NOMAGAR' => 'string',
        'IDT_PRNAGAR' => 'string',
    ];

    // You can also add any additional methods here for querying or business logic
}

// Example function to access the fields
 function getAgentDetails($matricule)
{
    return IdTagent::where('IDT_MATAG', $matricule)->first();
}