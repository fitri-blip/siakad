<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KRS extends Model
{
    protected $table = 'krs';
    protected $fillable = ['mahasiswa_id','jadwal_id','periode_krs_id','status'];
    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function jadwal() { return $this->belongsTo(JadwalKuliah::class); }
    public function periode() { return $this->belongsTo(PeriodeKRS::class); }
}