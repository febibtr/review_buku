<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'isbn';
    protected $keyType = 'string';

    public function penulis()
    {
        return $this->belongsToMany(Penulis::class, 'penulis_buku', 'isbn', relatedPivotKey: 'id_penulis');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'isbn', localKey: 'isbn');
    }
}
