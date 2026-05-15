<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKuliah extends Model
{
    protected $table = 'jadwal_kuliah';
    protected $fillable = ['mk_id','dosen_id','ruangan_id','tahun_ajaran_id','kelas','hari','jam_mulai','jam_selesai','kuota'];
    public function matakuliah() { return $this->belongsTo(Matakuliah::class, 'mk_id'); }
    public function dosen() { return $this->belongsTo(Dosen::class); }
    public function ruangan() { return $this->belongsTo(Ruangan::class); }
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function krs() { return $this->hasMany(KRS::class, 'jadwal_id'); }
    public function ujian() { return $this->hasMany(JadwalUjian::class, 'jadwal_id'); }
}