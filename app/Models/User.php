<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'can_add_book',
        'can_edit_book',
        'can_delete_book',
        'can_read_book'
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected static function booted()
    {
        static::creating(function($user){
            if (empty($user->role)) {
                $user->role='member';
            }
        });
    }
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function books(){
        return $this->hasMany(Buku::class);
    }
    public function authors(){
        return $this->hasMany(Author::class);
    }
    public function penerbits() {
        return $this->hasMany(Penerbit::class);
    }
    public function tahuns(){
        return $this->hasMany(Tahun::class);
    }
}
