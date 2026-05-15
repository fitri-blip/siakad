<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';
    protected $fillable = ['user_id','nidn','nama_lengkap','gelar_depan','gelar_belakang','prodi_id','no_hp','email'];
    public function user() { return $this->belongsTo(User::class); }
    public function prodi() { return $this->belongsTo(Prodi::class); }
    public function jadwal() { return $this->hasMany(JadwalKuliah::class); }
}