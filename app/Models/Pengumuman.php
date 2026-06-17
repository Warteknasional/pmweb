<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengungumans'; // Menyinkronkan nama tabel migration kamu
    protected $fillable = ['title', 'content'];
}