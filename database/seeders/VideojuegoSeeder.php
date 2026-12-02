<?php

namespace Database\Seeders;

use App\Models\Videojuego;
use Illuminate\Database\Seeder;

class VideojuegoSeeder extends Seeder
{
    public function run(): void
    {
        $juegos = [
            [
                'nombre' => 'Elden Ring',
                'plataforma' => 'PS5',
                'stock' => 12,
                'lanzamiento' => '2022-02-25',
                'precio' => 59.99,
            ],
            [
                'nombre' => 'Hollow Knight',
                'plataforma' => 'PC',
                'stock' => 25,
                'lanzamiento' => '2017-02-24',
                'precio' => 14.99,
            ],
            [
                'nombre' => 'The Legend of Zelda: Tears of the Kingdom',
                'plataforma' => 'Switch',
                'stock' => 8,
                'lanzamiento' => '2023-05-12',
                'precio' => 69.99,
            ],
        ];

        foreach ($juegos as $juego) {
            Videojuego::firstOrCreate(
                ['nombre' => $juego['nombre'], 'plataforma' => $juego['plataforma']],
                $juego
            );
        }
    }
}