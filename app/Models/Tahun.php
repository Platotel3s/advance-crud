<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tahun extends Model
{
    protected $table='tahuns';
    protected $fillable = ['tahun','user_id'];
    public function users(){
        return $this->belongsTo(User::class);
    }
    public function books(){
        return $this->hasMany(Buku::class);
    }
}
