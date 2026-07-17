<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $table='authors';
    protected $fillable = ['nama_penulis','user_id'];
    public function buku(){
        return $this->belongsToMany(Buku::class,'author_bukus', 'author_id', 'buku_id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function authorBuku(){
        return $this->hasMany(AuthorBuku::class);
    }
}
