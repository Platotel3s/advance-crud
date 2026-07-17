<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
    protected $table='penerbits';
    protected $fillable = ['nama_penerbit','user_id'];

    public function users(){
        return $this->belongsTo(User::class);
    }
    public function books(){
        return $this->hasMany(Buku::class);
    }
}
