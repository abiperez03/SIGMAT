<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = ['nombre', 'descripcion'];

    public $timestamps = false;

    // Relación con usuarios
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'rol_id');
    }

    // Relación muchos a muchos con permisos
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'rol_permiso', 'rol_id', 'permiso_id');
    }

    // Verificar si el rol tiene un permiso específico
    public function tienePermiso($clave)
    {
        return $this->permisos()->where('clave', $clave)->exists();
    }

    // Asignar un permiso al rol
    public function asignarPermiso($permisoId)
    {
        if (!$this->permisos()->where('permiso_id', $permisoId)->exists()) {
            $this->permisos()->attach($permisoId);
        }
    }

    // Remover un permiso del rol
    public function removerPermiso($permisoId)
    {
        $this->permisos()->detach($permisoId);
    }

    // Sincronizar permisos (reemplaza todos los permisos actuales)
    public function sincronizarPermisos(array $permisosIds)
    {
        $this->permisos()->sync($permisosIds);
    }
}