<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    use HasFactory;

    protected $table = 'configuraciones_supervisor_general';

    protected $fillable = [
        'usuario_id',
        'dias_laborales',
        'hora_inicio',
        'hora_fin',
        'tiempo_normal_horas',
        'tiempo_urgente_horas',
        'activar_notificaciones'
    ];

    protected $casts = [
        'dias_laborales' => 'array',
        'activar_notificaciones' => 'boolean'
    ];

    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}