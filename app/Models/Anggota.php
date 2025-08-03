<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $fillable = [
        'pendidikan_id',
        'keahlian_id',
        'nama',
        'jeniskelamin',
        'usia',
        'ttl',
        'tgl',
        'alamat',
        'pekerjaan',
        'nohp',
        'image',
    ];

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class);
    }

    public function keahlian()
    {
        return $this->belongsToMany(Keahlian::class);
    }
}