<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanAbsen extends Model
{
    use HasFactory;

    protected $fillable = [
        'tgl',
        'tanggal',
        'kelas',
        'status',
        'opr',
    ];
}
