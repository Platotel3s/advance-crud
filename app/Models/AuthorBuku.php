<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuthorBuku extends Model
{
    protected $table='autho_bukusr';
    protected $fillable = [
        'buku_id','author_id'
    ];
    public function books(){
        return $this->belongsTo(Buku::class);
    }
    public function authors() {
        return $this->belongsToMany(Author::class);
    }
}
