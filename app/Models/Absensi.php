<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $fillable = ['mahasiswa_id', 'jadwal_id', 'tanggal', 'status', 'keterangan'];

    public function mahasiswa() { return $this->belongsTo(Mahasiswa::class); }
    public function jadwal() { return $this->belongsTo(JadwalKuliah::class); }
}