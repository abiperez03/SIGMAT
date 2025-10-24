<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    // Nombre de la tabla
    protected $table = 'usuarios';

    // Campos asignables
    protected $fillable = [
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'usuario',
        'correo',
        'password',
        'rol_id'
    ];

    // Campos ocultos para arrays/json
    protected $hidden = [
        'password',
        'remember_token', // para sesiones de Laravel
    ];

    // Cast de atributos
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relación con roles
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id'); // Relaciona con tabla roles
    }

    // Sobrescribir el nombre del campo para login si quieres usar 'usuario'
    public function getAuthIdentifierName()
    {
        return 'usuario';
    }
}
