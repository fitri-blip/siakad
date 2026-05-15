<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';
    protected $fillable = ['kode_prodi', 'nama_prodi', 'fakultas', 'jenjang'];
    public function mahasiswa() { return $this->hasMany(Mahasiswa::class); }
    public function dosen() { return $this->hasMany(Dosen::class); }
    public function matakuliah() { return $this->hasMany(Matakuliah::class); }
}