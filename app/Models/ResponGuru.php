<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponGuru extends Model
{
    use HasFactory;
protected $fillable = ['nama_guru', 'kategori', 'respon'];

}
