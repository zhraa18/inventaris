<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_user';

    public $timestamps = false; // <---- MATIKAN TIMESTAMPS

    protected $fillable = [
        'nama',
        'nipp',
        'role',
        'alamat',
        'email',
        'password',
    ];

    public function getAuthIdentifierName()
    {
        return 'nipp'; // pakai nipp, bukan email
    }
}
