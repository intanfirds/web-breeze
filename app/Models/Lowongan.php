<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lowongan extends Model
{
    use HasFactory;

    protected $table = 'lowongan';
    protected $fillable = [
        'dept_id',
        'posisi',
        'quota',
        'deskripsi',
    ];

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'dept_id');
    }
}
