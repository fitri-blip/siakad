<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';
    protected $fillable = ['user_id','nim','nama_lengkap','prodi_id','angkatan','jenis_kelamin','alamat','no_hp','email','foto','ipk','total_sks','status'];
    public function user() { return $this->belongsTo(User::class); }
    public function prodi() { return $this->belongsTo(Prodi::class); }
    public function krs() { return $this->hasMany(KRS::class); }
}