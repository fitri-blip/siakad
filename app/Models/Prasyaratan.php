<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prasyarat extends Model
{
    protected $table = 'prasyarat';
    public $timestamps = false;
    protected $fillable = ['mk_id','mk_prasyarat_id'];
}