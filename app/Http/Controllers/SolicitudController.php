<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Solicitud;
use App\Models\Area;
use Carbon\Carbon;

class SolicitudController extends Controller
{
    
    // Mostrar formulario
    public function create()
    {
        try {
            $usuario = Auth::user();
            $areas = Area::all();
            
            $encabezado = null;
            $pieDepagina = null;
            
            return view('usuario.solicitud_mc', compact('usuario', 'areas', 'encabezado', 'pieDepagina'));
            
        } catch (\Exception $e) {
            dd('Error en create(): ' . $e->getMessage());
        }
    }

    // Guardar solicitud
    public function store(Request $request)
    {
        try {
            $request->validate([
                'area_destino_id' => 'required|exists:areas,id',
                'tipo_solicitud' => 'required|string',
                'area_solicitante' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'fecha_elaboracion' => 'required|date',
                'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'firma' => 'nullable|string',
                'es_urgente' => 'boolean'
            ]);

            $usuario = Auth::user();
            
            $folio = $this->generarFolio($request->area_destino_id);
            
            $imagenPath = null;
            if ($request->hasFile('imagen')) {
                $imagenPath = $request->file('imagen')->store('solicitudes/imagenes', 'public');
            }
            
            $firmaPath = null;
            if ($request->firma) {
                $firmaPath = $this->guardarFirmaBase64($request->firma, $folio);
            }
            
            $solicitud = Solicitud::create([
                'folio' => $folio,
                'usuario_id' => $usuario->id,
                'area_destino_id' => $request->area_destino_id,
                'tipo_solicitud' => $request->tipo_solicitud,
                'descripcion' => $request->descripcion,
                'imagen' => $imagenPath,
                'es_urgente' => $request->es_urgente ?? false,
                'estado' => 'pendiente',
                'fecha_elaboracion' => $request->fecha_elaboracion,
                'firma_solicitante' => $firmaPath
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Solicitud creada exitosamente',
                'folio' => $folio,
                'solicitud_id' => $solicitud->id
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
                'message' => 'Error al crear la solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    // Generar folio automático
    private function generarFolio($areaId)
    {
        $area = Area::find($areaId);
        $prefijo = match($area->nombre) {
            'Mantenimiento' => 'F',
            'Cómputo' => 'C',
            'Recursos y Materiales' => 'R',
            default => 'S'
        };
        
        $year = Carbon::now()->year;
        $ultimaSolicitud = Solicitud::where('folio', 'LIKE', $prefijo . '%')
                                    ->whereYear('created_at', $year)
                                    ->orderBy('id', 'desc')
                                    ->first();
        
        if ($ultimaSolicitud) {
            preg_match('/\d+/', $ultimaSolicitud->folio, $matches);
            $numero = isset($matches[0]) ? intval($matches[0]) + 1 : 1;
        } else {
            $numero = 1;
        }
        
        return $prefijo . str_pad($numero, 2, '0', STR_PAD_LEFT) . 'M';
    }

    // Guardar firma en base64 como imagen
    private function guardarFirmaBase64($base64String, $folio)
    {
        try {
            $image = str_replace('data:image/png;base64,', '', $base64String);
            $image = str_replace(' ', '+', $image);
            $imageName = 'firma_' . $folio . '_' . time() . '.png';
            
            Storage::disk('public')->put('solicitudes/firmas/' . $imageName, base64_decode($image));
            
            return 'solicitudes/firmas/' . $imageName;
        } catch (\Exception $e) {
            return null;
        }
    }

    // Ver historial de solicitudes del usuario
    public function index()
    {
        $usuario = Auth::user();
        $solicitudes = Solicitud::where('usuario_id', $usuario->id)
                                ->with('areaDestino')
                                ->orderBy('created_at', 'desc')
                                ->get();
        
        return view('usuario.historial_solicitudes', compact('solicitudes'));
    }

    // Ver detalles de una solicitud específica
    public function show($id)
    {
        try {
            $solicitud = Solicitud::with(['usuario', 'areaDestino'])->findOrFail($id);
            
            if ($solicitud->usuario_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para ver esta solicitud'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'folio' => $solicitud->folio,
                'area' => $solicitud->areaDestino->nombre,
                'tipo_solicitud' => $solicitud->tipo_solicitud,
                'descripcion' => $solicitud->descripcion,
                'imagen' => $solicitud->imagen,
                'es_urgente' => $solicitud->es_urgente,
                'estado' => $solicitud->estado,
                'estadoTexto' => $solicitud->getEstadoTexto(),
                'estadoClase' => $solicitud->getEstadoClase(),
                'fecha_elaboracion' => $solicitud->fecha_elaboracion->format('d/m/Y'),
                'created_at' => $solicitud->created_at->format('d/m/Y H:i'),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar la solicitud'
            ], 500);
        }
    }

    // Firmar solicitud atendida
    public function firmarSolicitud($id)
    {
        try {
            $solicitud = Solicitud::findOrFail($id);
            
            // Verificar que la solicitud pertenece al usuario
            if ($solicitud->usuario_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para firmar esta solicitud'
                ], 403);
            }

            // Verificar que la solicitud esté atendida
            if ($solicitud->estado !== 'atendida') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo se pueden firmar solicitudes atendidas'
                ], 400);
            }

            // Verificar que el usuario tenga firma registrada
            $usuario = Auth::user();
            if (!$usuario->cuenta || !$usuario->cuenta->firma_url) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes una firma registrada. Ve a tu cuenta para crear una.'
                ], 400);
            }

            // Verificar si ya está firmada
            if ($solicitud->firma_usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta solicitud ya ha sido firmada'
                ], 400);
            }

            // Copiar la firma del usuario a la solicitud
            $firmaUsuario = $usuario->cuenta->firma_url;
            $nuevoNombreFirma = 'solicitudes/firmas/firma_usuario_' . $solicitud->folio . '_' . time() . '.png';
            
            Storage::disk('public')->copy($firmaUsuario, $nuevoNombreFirma);

            // Actualizar la solicitud con la firma
            $solicitud->update([
                'firma_usuario' => $nuevoNombreFirma,
                'fecha_firma_usuario' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Solicitud firmada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al firmar la solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    // Cancelar una solicitud
    public function destroy($id)
    {
        try {
            $solicitud = Solicitud::findOrFail($id);
            
            if ($solicitud->usuario_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para cancelar esta solicitud'
                ], 403);
            }

            if ($solicitud->estado !== 'pendiente') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo se pueden cancelar solicitudes pendientes'
                ], 400);
            }

            if ($solicitud->imagen) {
                Storage::disk('public')->delete($solicitud->imagen);
            }
            if ($solicitud->firma_solicitante) {
                Storage::disk('public')->delete($solicitud->firma_solicitante);
            }

            $solicitud->delete();

            return response()->json([
                'success' => true,
                'message' => 'Solicitud cancelada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cancelar la solicitud'
            ], 500);
        }
    }
}