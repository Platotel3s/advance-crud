<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class Admin extends Model
{
    protected $table='admins';
    protected $fillable = [
        'username','email','password','role'
    ];
    #[Override]
    protected function casts():array
    {
        return[
            'email_verified_at'=>'datetime',
            'password'=>'hashed'
        ];
    }
    #[Override]
    protected static function booted()
    {
        static::creating(function($user){
            if (empty($user->role)) {
                $user->role='admin';
            }
        });
    }
}
