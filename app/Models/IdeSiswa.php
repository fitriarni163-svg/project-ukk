<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdeSiswa extends Model
{
    use HasFactory;

    protected $table = 'ide_siswa';
    protected $fillable = ['id_siswa', 'nama', 'ide'];
}
