<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keahlian extends Model
{
    use HasFactory;

    protected $fillable = [
        'kualifikasi',
    ];

    public function anggota()
    {
        return $this->belongsToMany(Anggota::class);
    }
}