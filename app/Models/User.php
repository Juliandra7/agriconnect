<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'nama_lengkap',
        'email',
        'password',
        'role',
        'foto_profil',
        'alamat_pengiriman',
        'status_verifikasi',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}