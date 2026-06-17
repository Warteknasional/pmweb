<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['user_id', 'wali_murid_id', 'name', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function waliMurid()
    {
        return $this->belongsTo(WaliMurid::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}