<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $fillable = ['tahun','semester','status'];
    public function periode() { return $this->hasMany(PeriodeKRS::class); }
    public function jadwal() { return $this->hasMany(JadwalKuliah::class); }
}