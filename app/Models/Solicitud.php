<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';

    protected $fillable = [
        'folio',
        'usuario_id',
        'area_destino_id',
        'tipo_solicitud',
        'descripcion',
        'imagen',
        'es_urgente',
        'estado',
        'fecha_elaboracion',
        'firma_solicitante'
    ];

    protected $casts = [
        'es_urgente' => 'boolean',
        'fecha_elaboracion' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Relación con Area
    public function areaDestino()
    {
        return $this->belongsTo(Area::class, 'area_destino_id');
    }

    // Método para obtener fecha formateada
    public function getFechaFormateada()
    {
        $diff = Carbon::now()->diffInMinutes($this->created_at);
        
        if ($diff < 60) {
            return "Hace {$diff}m";
        } elseif ($diff < 1440) {
            $hours = floor($diff / 60);
            return "Hace {$hours}h";
        } elseif ($diff < 2880) {
            return "Ayer";
        } else {
            return $this->created_at->format('d/m/Y');
        }
    }

    // Método para obtener clase CSS según estado
    public function getEstadoClase()
    {
        return match($this->estado) {
            'pendiente' => 'pendiente',
            'en_proceso' => 'en-proceso',
            'atendida' => 'completado',
            default => 'pendiente',
        };
    }

    // Método para obtener texto del estado
    public function getEstadoTexto()
    {
        return match($this->estado) {
            'pendiente' => 'Pendiente',
            'en_proceso' => 'En proceso',
            'atendida' => 'Completado',
            default => 'Desconocido',
        };
    }
}