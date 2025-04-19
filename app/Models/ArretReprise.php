<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArretReprise extends Model
{
    use HasFactory;

    protected $table = 'arret_reprise'; // Explicit table name

    protected $fillable = [
        'employee_name',
        'position',
        'department',
        'matricule',
        'departmentId',
        'reason',
        'date_time',
        'type_arret',      // 0 = arret, 1 = reprise
        'document',
        'status_chef',     // 0 or 1
        'status_dmb',      // 0 or 1
        'created_at',
        'updated_at',
    ];

    public $timestamps = true; // If you're using created_at & updated_at

    public function getDocumentUrlAttribute()
{
    return $this->document ? asset('storage/' . $this->document) : null;
}
    protected $appends = ['document_url'];

}
