<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajarans';
    protected $fillable = ['name'];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'mata_pelajaran_id');
    }
}