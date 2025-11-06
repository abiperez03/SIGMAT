<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Configuracion;
use App\Models\Periodo;
use App\Models\Plantilla;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ConfiguracionController extends Controller
{
    // Mostrar vista de configuración
    public function index()
    {
        $usuario = Auth::user();
        $configuracion = Configuracion::where('usuario_id', $usuario->id)->first();
        $periodos = Periodo::orderBy('fecha_inicio', 'desc')->get();
        $plantillas = Plantilla::where('usuario_id', $usuario->id)->get();

        return view('supervisor.configuracion', compact('configuracion', 'periodos', 'plantillas'));
    }

    // Obtener configuración actual
    public function obtener()
    {
        $usuario = Auth::user();
        $configuracion = Configuracion::where('usuario_id', $usuario->id)->first();

        if (!$configuracion) {
            $configuracion = Configuracion::create([
                'usuario_id' => $usuario->id,
                'dias_laborales' => ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'],
                'hora_inicio' => '08:00:00',
                'hora_fin' => '18:00:00',
                'tiempo_normal_horas' => 48,
                'tiempo_urgente_horas' => 4,
                'activar_notificaciones' => true
            ]);
        }

        return response()->json([
            'success' => true,
            'configuracion' => $configuracion
        ]);
    }

    // Guardar configuración general
    public function guardar(Request $request)
    {
        try {
            $request->validate([
                'dias_laborales' => 'required|array',
                'hora_inicio' => 'required|string',
                'hora_fin' => 'required|string',
                'tiempo_normal_horas' => 'required|integer|min:1',
                'tiempo_urgente_horas' => 'required|integer|min:1',
                'activar_notificaciones' => 'required|boolean'
            ]);

            $usuario = Auth::user();
            $configuracion = Configuracion::where('usuario_id', $usuario->id)->first();

            $datos = [
                'usuario_id' => $usuario->id,
                'dias_laborales' => $request->dias_laborales,
                'hora_inicio' => $request->hora_inicio,
                'hora_fin' => $request->hora_fin,
                'tiempo_normal_horas' => $request->tiempo_normal_horas,
                'tiempo_urgente_horas' => $request->tiempo_urgente_horas,
                'activar_notificaciones' => $request->activar_notificaciones
            ];

            if ($configuracion) {
                $configuracion->update($datos);
            } else {
                $configuracion = Configuracion::create($datos);
            }

            return response()->json([
                'success' => true,
                'message' => 'Configuración guardada correctamente',
                'configuracion' => $configuracion
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar configuración: ' . $e->getMessage()
            ], 500);
        }
    }

    // ========== PERIODOS ==========

    public function listarPeriodos()
    {
        try {
            $periodos = Periodo::orderBy('fecha_inicio', 'desc')->get();

            return response()->json([
                'success' => true,
                'periodos' => $periodos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar periodos'
            ], 500);
        }
    }

    public function crearPeriodo(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:100',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after:fecha_inicio'
            ]);

            $periodo = Periodo::create([
                'nombre' => $request->nombre,
                'fecha_inicio' => $request->fecha_inicio,
                'fecha_fin' => $request->fecha_fin,
                'activo' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Periodo creado correctamente',
                'periodo' => $periodo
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
                'message' => 'Error al crear periodo: ' . $e->getMessage()
            ], 500);
        }
    }

    public function eliminarPeriodo($id)
    {
        try {
            $periodo = Periodo::findOrFail($id);
            $periodo->delete();

            return response()->json([
                'success' => true,
                'message' => 'Periodo eliminado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar periodo'
            ], 500);
        }
    }

    // ========== PLANTILLAS ==========

    public function listarPlantillas()
    {
        try {
            $usuario = Auth::user();
            $plantillas = Plantilla::where('usuario_id', $usuario->id)->get();

            return response()->json([
                'success' => true,
                'plantillas' => $plantillas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar plantillas'
            ], 500);
        }
    }

    public function crearPlantilla(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:100',
                'header' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'footer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $usuario = Auth::user();
            $data = [
                'usuario_id' => $usuario->id,
                'nombre' => $request->nombre
            ];

            if ($request->hasFile('header')) {
                $path = $request->file('header')->store('plantillas/encabezados', 'public');
                $data['encabezado_url'] = $path;
            }

            if ($request->hasFile('footer')) {
                $path = $request->file('footer')->store('plantillas/pies', 'public');
                $data['pie_url'] = $path;
            }

            $plantilla = Plantilla::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla creada correctamente',
                'plantilla' => $plantilla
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
                'message' => 'Error al crear plantilla: ' . $e->getMessage()
            ], 500);
        }
    }

    public function actualizarPlantilla(Request $request, $id)
    {
        try {
            $usuario = Auth::user();
            $plantilla = Plantilla::where('id', $id)->where('usuario_id', $usuario->id)->firstOrFail();

            $request->validate([
                'nombre' => 'required|string|max:100',
                'header' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'footer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $data = ['nombre' => $request->nombre];

            if ($request->hasFile('header')) {
                if ($plantilla->encabezado_url && Storage::disk('public')->exists($plantilla->encabezado_url)) {
                    Storage::disk('public')->delete($plantilla->encabezado_url);
                }
                $path = $request->file('header')->store('plantillas/encabezados', 'public');
                $data['encabezado_url'] = $path;
            }

            if ($request->hasFile('footer')) {
                if ($plantilla->pie_url && Storage::disk('public')->exists($plantilla->pie_url)) {
                    Storage::disk('public')->delete($plantilla->pie_url);
                }
                $path = $request->file('footer')->store('plantillas/pies', 'public');
                $data['pie_url'] = $path;
            }

            $plantilla->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Plantilla actualizada correctamente',
                'plantilla' => $plantilla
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
                'message' => 'Error al actualizar plantilla: ' . $e->getMessage()
            ], 500);
        }
    }

    public function eliminarPlantilla($id)
    {
        try {
            $usuario = Auth::user();
            $plantilla = Plantilla::where('id', $id)->where('usuario_id', $usuario->id)->firstOrFail();

            if ($plantilla->encabezado_url && Storage::disk('public')->exists($plantilla->encabezado_url)) {
                Storage::disk('public')->delete($plantilla->encabezado_url);
            }

            if ($plantilla->pie_url && Storage::disk('public')->exists($plantilla->pie_url)) {
                Storage::disk('public')->delete($plantilla->pie_url);
            }

            $plantilla->delete();

            return response()->json([
                'success' => true,
                'message' => 'Plantilla eliminada correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar plantilla'
            ], 500);
        }
    }

    // ========== CONFIGURACIÓN DE USUARIO ==========

    public function indexUsuario()
    {
        $usuario = Auth::user();
        
        $configuracion = DB::table('configuraciones_usuario')->where('usuario_id', $usuario->id)->first();
        
        if (!$configuracion) {
            DB::table('configuraciones_usuario')->insert([
                'usuario_id' => $usuario->id,
                'notificar_solicitudes' => true,
                'notificar_cambios_estado' => true,
                'notificar_mensajes_area' => true,
                'canal_notificacion' => 'correo',
                'activar_notificaciones' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            $configuracion = DB::table('configuraciones_usuario')->where('usuario_id', $usuario->id)->first();
        }

        return view('usuario.configuracion', compact('configuracion'));
    }

    public function obtenerConfiguracionUsuario()
    {
        $usuario = Auth::user();
        
        $configuracion = DB::table('configuraciones_usuario')->where('usuario_id', $usuario->id)->first();
        
        if (!$configuracion) {
            DB::table('configuraciones_usuario')->insert([
                'usuario_id' => $usuario->id,
                'notificar_solicitudes' => true,
                'notificar_cambios_estado' => true,
                'notificar_mensajes_area' => true,
                'canal_notificacion' => 'correo',
                'activar_notificaciones' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            $configuracion = DB::table('configuraciones_usuario')->where('usuario_id', $usuario->id)->first();
        }

        return response()->json([
            'success' => true,
            'configuracion' => $configuracion
        ]);
    }

    public function guardarConfiguracionUsuario(Request $request)
    {
        try {
            $request->validate([
                'notificar_solicitudes' => 'required|boolean',
                'notificar_cambios_estado' => 'required|boolean',
                'notificar_mensajes_area' => 'required|boolean',
                'canal_notificacion' => 'required|in:correo,sistema,ambos',
                'activar_notificaciones' => 'required|boolean'
            ]);

            $usuario = Auth::user();
            
            DB::table('configuraciones_usuario')->updateOrInsert(
                ['usuario_id' => $usuario->id],
                [
                    'notificar_solicitudes' => $request->notificar_solicitudes,
                    'notificar_cambios_estado' => $request->notificar_cambios_estado,
                    'notificar_mensajes_area' => $request->notificar_mensajes_area,
                    'canal_notificacion' => $request->canal_notificacion,
                    'activar_notificaciones' => $request->activar_notificaciones,
                    'updated_at' => now()
                ]
            );
            
            $configuracion = DB::table('configuraciones_usuario')->where('usuario_id', $usuario->id)->first();

            return response()->json([
                'success' => true,
                'message' => 'Configuración guardada correctamente',
                'configuracion' => $configuracion
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar configuración: ' . $e->getMessage()
            ], 500);
        }
    }
}