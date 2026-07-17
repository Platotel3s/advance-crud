<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Buku extends Model
{
    protected $table = 'bukus';
    protected $fillable = [
        'judul',
        'user_id',
        'penerbit_id',
        'tahun_id'
    ];
    protected static function booted()
    {
        static::creating(function($user){
            if (empty($user->user_id)) {
                $user->user_id=Auth::id();
            }
        });
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function penerbit()
    {
        return $this->belongsTo(Penerbit::class);
    }
    public function tahun()
    {
        return $this->belongsTo(Tahun::class);
    }
    public function penulis()
    {
        return $this->belongsToMany(Author::class, 'author_bukus', 'buku_id', 'author_id');
    }
}
