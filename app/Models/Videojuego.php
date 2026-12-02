<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Videojuego extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'plataforma',
        'stock',
        'lanzamiento',
        'precio',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'lanzamiento' => 'date',
            'precio' => 'decimal:2',
        ];
    }
}