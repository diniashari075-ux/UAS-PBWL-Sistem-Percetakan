<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'tb_users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'user_name',
        'user_password',
        'user_namalengkap',
        'user_aktif',
    ];

    protected $hidden = ['user_password'];

    protected function casts(): array
    {
        return [
            'user_aktif' => 'boolean',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->user_password;
    }
}
