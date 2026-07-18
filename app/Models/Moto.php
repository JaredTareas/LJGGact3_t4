<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Moto extends Model
{
    use HasFactory;

    protected $fillable = [
        'modelo',
        'precio',
        'cilindraje',
        'marca_id'
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }


    public function accesorios()
    {
        return $this->belongsToMany(Accesorio::class);
    }
}