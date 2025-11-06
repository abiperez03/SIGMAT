<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $table = 'areas';
    
    public $timestamps = false; // ← AGREGAR ESTA LÍNEA
    
    protected $fillable = ['nombre', 'descripcion'];

    // Relación con cuentas de usuarios
    public function cuentas()
    {
        return $this->hasMany(Cuenta::class, 'area_id');
    }

    // Relación con solicitudes
    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class, 'area_destino_id', 'id');
    }
}