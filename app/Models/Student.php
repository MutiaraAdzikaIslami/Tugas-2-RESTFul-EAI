<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Tambahkan properti fillable agar kolom bisa diisi secara massal
    protected $fillable = [
        'nama',
        'nim',
        'fakultas',
        'jurusan',
    ];
}
