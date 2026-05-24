<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Etiqueta;

class EtiquetaSeeder extends Seeder
{
    public function run(): void
    {
        $etiquetas = [
            'Gracioso',
            'Anime',
            'Gaming',
            'Gatos',
            'Fútbol',
            'Random',
            'Escuela',
            'Programación',
        ];

        foreach ($etiquetas as $etiqueta) {
            Etiqueta::create([
                'descripcion' => $etiqueta,
            ]);
        }
    }
}