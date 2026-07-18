<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Accesorio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'precio'
    ];


    public function motos()
    {
        return $this->belongsToMany(Moto::class);
    }
}