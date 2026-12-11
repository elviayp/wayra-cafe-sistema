<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CajaChica extends Model
{
    use HasFactory;

    protected $table = 'caja_chica';

    // AQUÍ ESTÁ EL ERROR: Faltaban los campos nuevos
    protected $fillable = [
        'user_id',
        'monto',
        'descripcion',
        'hora_apertura',
        'hora_cierre',
        'monto_inicial',
        'monto_final',
        'estado_turno'
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'monto_inicial' => 'decimal:2',
        'monto_final' => 'decimal:2',
        'hora_apertura' => 'datetime',
        'hora_cierre' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}