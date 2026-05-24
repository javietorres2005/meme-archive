<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etiqueta extends Model
{
    protected $fillable = [
        'descripcion',
    ];

    public function memes()
    {
        return $this->belongsToMany(Meme::class);
    }
}