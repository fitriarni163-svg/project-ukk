<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kritik extends Model
{
    use HasFactory;

    protected $table = 'kritiks'; // nama tabel
    protected $fillable = ['nama', 'kritik']; // kolom yang bisa diisi
}

