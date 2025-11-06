<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\Permiso;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{
    /**
     * Obtener todos los roles con sus permisos
     */
    public function listar()
    {
        try {
            $roles = Rol::with('permisos')->get();
            
            return response()->json([
                'success' => true,
                'roles' => $roles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar roles'
            ], 500);
        }
    }

    /**
     * Obtener todos los permisos agrupados por módulo
     */
    public function listarPermisos()
    {
        try {
            $permisos = Permiso::all();
            
            // Agrupar permisos por módulo
            $permisosPorModulo = $permisos->groupBy('modulo');
            
            return response()->json([
                'success' => true,
                'permisos' => $permisosPorModulo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar permisos'
            ], 500);
        }
    }

    /**
     * Obtener un rol específico con sus permisos
     */
    public function obtener($id)
    {
        try {
            $rol = Rol::with('permisos')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'rol' => $rol
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Rol no encontrado'
            ], 404);
        }
    }

    /**
     * Actualizar permisos de un rol
     */
    public function actualizarPermisos(Request $request, $id)
    {
        try {
            $request->validate([
                'permisos' => 'required|array',
                'permisos.*' => 'exists:permisos,id'
            ]);

            $rol = Rol::findOrFail($id);

            // Sincronizar permisos (elimina los anteriores y agrega los nuevos)
            $rol->sincronizarPermisos($request->permisos);

            return response()->json([
                'success' => true,
                'message' => "Permisos del rol '{$rol->nombre}' actualizados correctamente",
                'rol' => $rol->load('permisos')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar permisos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar descripción de un rol
     */
    public function actualizarDescripcion(Request $request, $id)
    {
        try {
            $request->validate([
                'descripcion' => 'nullable|string|max:500'
            ]);

            $rol = Rol::findOrFail($id);
            $rol->update(['descripcion' => $request->descripcion]);

            return response()->json([
                'success' => true,
                'message' => 'Descripción actualizada correctamente',
                'rol' => $rol
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar descripción'
            ], 500);
        }
    }

    /**
     * Obtener estadísticas de un rol
     */
    public function estadisticas($id)
    {
        try {
            $rol = Rol::with('usuarios', 'permisos')->findOrFail($id);
            
            $stats = [
                'total_usuarios' => $rol->usuarios->count(),
                'total_permisos' => $rol->permisos->count(),
                'permisos_por_modulo' => $rol->permisos->groupBy('modulo')->map->count()
            ];

            return response()->json([
                'success' => true,
                'rol' => $rol->nombre,
                'estadisticas' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas'
            ], 500);
        }
    }
}