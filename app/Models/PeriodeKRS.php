<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeKRS extends Model
{
    protected $table = 'periode_krs';
    protected $fillable = ['tahun_ajaran_id','nama_periode','tgl_mulai','tgl_selesai','status'];
    protected $casts = ['tgl_mulai' => 'date', 'tgl_selesai' => 'date'];
    public function tahunAjaran() { return $this->belongsTo(TahunAjaran::class); }
    public function krs() { return $this->hasMany(KRS::class); }
}