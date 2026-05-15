<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matakuliah extends Model
{
    protected $table = 'matakuliah';
    protected $fillable = ['kode_mk','nama_mk','sks','semester','jenis','prodi_id'];
    public function prodi() { return $this->belongsTo(Prodi::class); }
    public function jadwal() { return $this->hasMany(JadwalKuliah::class, 'mk_id'); }
    public function nilai() { return $this->hasMany(Nilai::class, 'mk_id'); }
}