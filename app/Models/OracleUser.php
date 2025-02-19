<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOracle extends Model
{
    protected $connection = 'oracle'; // Specify the connection to Oracle
    protected $table = 'USERS'; // Just the table name, Oracle will handle the schema
    protected $primaryKey = 'UTIL'; // Adjust based on your primary key
    public $incrementing = false; // If the primary key is not auto-incremented

    protected $fillable = ['UTIL', 'COD_CENT']; // Add any other fields you need

    // Optionally, if UTIL is a string, set the casts
    protected $casts = [
        'UTIL' => 'string',
        'COD_CENT' => 'string',
    ];
}