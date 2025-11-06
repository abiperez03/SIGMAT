<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Area;
use Illuminate\Support\Facades\DB;

class AreaController extends Controller
{
    /**
     * Mostrar la vista de gestión de áreas (solo para supervisor)
     */
    public function index()
    {
        try {
            $areas = Area::withCount('solicitudes')->orderBy('nombre')->get();
            return view('supervisor.gestion_areas', compact('areas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar las áreas: ' . $e->getMessage());
        }
    }

    /**
     * Obtener todas las áreas (API JSON)
     */
    public function listar()
    {
        try {
            $areas = Area::withCount('solicitudes')
                        ->orderBy('nombre')
                        ->get();
            
            return response()->json([
                'success' => true,
                'areas' => $areas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las áreas'
            ], 500);
        }
    }

    /**
     * Crear una nueva área
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:100|unique:areas,nombre',
                'descripcion' => 'nullable|string|max:500'
            ], [
                'nombre.required' => 'El nombre del área es obligatorio',
                'nombre.unique' => 'Ya existe un área con este nombre',
                'nombre.max' => 'El nombre no puede superar los 100 caracteres'
            ]);

            $area = Area::create([
                'nombre' => trim($request->nombre),
                'descripcion' => trim($request->descripcion)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Área creada exitosamente',
                'area' => $area
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el área: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar una área específica
     */
    public function show($id)
    {
        try {
            $area = Area::withCount('solicitudes')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'area' => $area
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Área no encontrada'
            ], 404);
        }
    }

    /**
     * Actualizar un área existente
     */
    public function update(Request $request, $id)
    {
        try {
            $area = Area::findOrFail($id);

            $request->validate([
                'nombre' => 'required|string|max:100|unique:areas,nombre,' . $id,
                'descripcion' => 'nullable|string|max:500'
            ], [
                'nombre.required' => 'El nombre del área es obligatorio',
                'nombre.unique' => 'Ya existe un área con este nombre',
                'nombre.max' => 'El nombre no puede superar los 100 caracteres'
            ]);

            $area->update([
                'nombre' => trim($request->nombre),
                'descripcion' => trim($request->descripcion)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Área actualizada exitosamente',
                'area' => $area
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el área'
            ], 500);
        }
    }

    /**
     * Eliminar un área
     */
    public function destroy($id)
    {
        try {
            $area = Area::findOrFail($id);

            // Verificar si tiene solicitudes asociadas
            $solicitudesCount = $area->solicitudes()->count();
            
            if ($solicitudesCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "No se puede eliminar el área '{$area->nombre}' porque tiene {$solicitudesCount} solicitud(es) asociada(s)"
                ], 400);
            }

            // Verificar si tiene cuentas de usuarios asociadas
            $cuentasCount = $area->cuentas()->count();
            
            if ($cuentasCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "No se puede eliminar el área '{$area->nombre}' porque tiene {$cuentasCount} usuario(s) asignado(s)"
                ], 400);
            }

            $nombreArea = $area->nombre;
            $area->delete();

            return response()->json([
                'success' => true,
                'message' => "Área '{$nombreArea}' eliminada exitosamente"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el área'
            ], 500);
        }
    }

    /**
     * Obtener estadísticas de un área
     */
    public function estadisticas($id)
    {
        try {
            $area = Area::findOrFail($id);
            
            $stats = [
                'total_solicitudes' => $area->solicitudes()->count(),
                'solicitudes_pendientes' => $area->solicitudes()->where('estado', 'pendiente')->count(),
                'solicitudes_en_proceso' => $area->solicitudes()->where('estado', 'en_proceso')->count(),
                'solicitudes_atendidas' => $area->solicitudes()->where('estado', 'atendida')->count(),
                'solicitudes_urgentes' => $area->solicitudes()->where('es_urgente', true)->count(),
                'usuarios_asignados' => $area->cuentas()->count()
            ];

            return response()->json([
                'success' => true,
                'area' => $area->nombre,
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
