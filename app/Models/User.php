<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['username', 'password', 'role', 'last_login', 'is_active'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['is_active' => 'boolean', 'last_login' => 'datetime'];

    public function mahasiswa() { return $this->hasOne(Mahasiswa::class); }
    public function dosen() { return $this->hasOne(Dosen::class); }
    public function isAdmin() { return $this->role === 'admin'; }
    public function isDosen() { return $this->role === 'dosen'; }
    public function isMahasiswa() { return $this->role === 'mahasiswa'; }
}