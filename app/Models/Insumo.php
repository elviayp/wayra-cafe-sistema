<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insumo extends Model
{
    use HasFactory;

    protected $table = 'insumos';
    protected $fillable = [
        'categoria_id',
        'nombre',
        'stock_actual',
        'stock_minimo',
        'unidad_medida'
    ];

    protected $casts = [
        'stock_actual' => 'decimal:2',
        'stock_minimo' => 'decimal:2',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class);
    }

    public function mermas()
    {
        return $this->hasMany(Merma::class);
    }

    /**
     * Semáforo de stock según el mínimo.
     */
    public function getSemaforoAttribute(): string
    {
        if ($this->stock_actual <= 0) return 'critico';
        if ($this->stock_actual <= $this->stock_minimo) return 'precaucion';
        return 'suficiente';
    }
}