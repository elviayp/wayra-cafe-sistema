<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';
    protected $fillable = ['nombre', 'precio', 'categoria', 'estado'];

    protected $casts = [
        'precio' => 'decimal:2',
        'estado' => 'boolean',
    ];

    public function recetas()
    {
        return $this->hasMany(Receta::class);
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class);
    }
}