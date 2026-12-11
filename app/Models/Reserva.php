<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'reservas';
    protected $fillable = [
        'nombre_cliente',
        'telefono',
        'fecha_hora',
        'cantidad_personas',
        'mesa_id',
        'adelanto'
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'adelanto' => 'decimal:2',
    ];

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }
}