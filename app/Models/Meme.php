<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meme extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'titulo',
        'archivo',
    ];

    public function etiquetas()
    {
        return $this->belongsToMany(Etiqueta::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}