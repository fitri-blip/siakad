<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $fillable = ['mahasiswa_id','mk_id','tahun_ajaran_id','nilai_angka','nilai_huruf','bobot','status'];
    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function matakuliah() { return $this->belongsTo(Matakuliah::class, 'mk_id'); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
}