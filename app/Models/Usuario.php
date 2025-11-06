<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'usuario',
        'correo',
        'password',
        'rol_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relación con Rol
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    // Relación con Cuenta (uno a uno)
    public function cuenta()
    {
        return $this->hasOne(Cuenta::class, 'usuario_id');
    }

    // Relación con solicitudes
    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class, 'usuario_id');
    }

    // Verificar si el usuario tiene un permiso específico
    public function tienePermiso($clave)
    {
        return $this->rol && $this->rol->tienePermiso($clave);
    }

    // Verificar si el usuario tiene alguno de los permisos dados
    public function tieneAlgunPermiso(array $claves)
    {
        if (!$this->rol) return false;
        
        foreach ($claves as $clave) {
            if ($this->tienePermiso($clave)) {
                return true;
            }
        }
        return false;
    }

    // Verificar si el usuario tiene todos los permisos dados
    public function tieneTodosPermisos(array $claves)
    {
        if (!$this->rol) return false;
        
        foreach ($claves as $clave) {
            if (!$this->tienePermiso($clave)) {
                return false;
            }
        }
        return true;
    }
}