<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Solicitud;
use App\Models\Area;
use App\Models\Configuracion; // 👈 AGREGAR ESTA LÍNEA
use Illuminate\Support\Facades\DB;
use PDF; // 👈 AGREGAR ESTA LÍNEA

class EncargadoController extends Controller
{
    public function inicio()
    {
        $usuario = Auth::user();

        if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
            return redirect()->route('areas.cuenta')->with('error', 'Debes tener un área asignada.');
        }

        $areaId = $usuario->cuenta->area_id;
        $area = Area::find($areaId);

        $totalSolicitudes = Solicitud::where('area_destino_id', $areaId)->count();

        $solicitudesPorEstado = Solicitud::where('area_destino_id', $areaId)
            ->select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->pluck('total', 'estado')
            ->toArray();

        $solicitudesRecientes = Solicitud::where('area_destino_id', $areaId)
            ->with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('areas.inicio', compact(
            'area',
            'totalSolicitudes',
            'solicitudesPorEstado',
            'solicitudesRecientes'
        ));
    }

    public function obtenerEstadisticas()
    {
        $usuario = Auth::user();

        if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
            return response()->json(['error' => 'Área no asignada'], 403);
        }

        $areaId = $usuario->cuenta->area_id;

        $totalSolicitudes = Solicitud::where('area_destino_id', $areaId)->count();

        $porEstado = Solicitud::where('area_destino_id', $areaId)
            ->select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->estado => $item->total];
            });

        $mantenimiento = $porEstado->get('pendiente', 0);
        $computo = $porEstado->get('en_proceso', 0);
        $recursos = $porEstado->get('atendida', 0);

        return response()->json([
            'total' => $totalSolicitudes,
            'mantenimiento' => $mantenimiento,
            'computo' => $computo,
            'recursos' => $recursos,
            'porcentajes' => [
                'mantenimiento' => $totalSolicitudes > 0 ? round(($mantenimiento / $totalSolicitudes) * 100) : 0,
                'computo' => $totalSolicitudes > 0 ? round(($computo / $totalSolicitudes) * 100) : 0,
                'recursos' => $totalSolicitudes > 0 ? round(($recursos / $totalSolicitudes) * 100) : 0,
            ]
        ]);
    }

    public function obtenerSolicitudes(Request $request)
    {
        $usuario = Auth::user();

        if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
            return response()->json(['error' => 'Área no asignada'], 403);
        }

        $areaId = $usuario->cuenta->area_id;

        $orden = $request->get('orden', 'reciente');
        $limite = $request->get('limite', 10);
        $offset = $request->get('offset', 0);

        $query = Solicitud::where('area_destino_id', $areaId)
            ->with(['usuario', 'areaDestino']);

        if ($orden === 'antiguo') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $total = $query->count();

        $solicitudes = $query->skip($offset)->take($limite)->get();

        $datos = $solicitudes->map(function ($solicitud) {
            return [
                'id' => $solicitud->id,
                'folio' => $solicitud->folio,
                'fecha' => $solicitud->getFechaFormateada(),
                'fecha_completa' => $solicitud->created_at->format('d/m/Y'),
                'area' => $solicitud->areaDestino->nombre ?? 'N/A',
                'estado' => $solicitud->getEstadoTexto(),
                'estado_clase' => $solicitud->getEstadoClase(),
                'es_urgente' => $solicitud->es_urgente
            ];
        });

        return response()->json([
            'solicitudes' => $datos,
            'total' => $total,
            'hayMas' => ($offset + $limite) < $total
        ]);
    }

    public function verDetalleSolicitud($id)
    {
        $usuario = Auth::user();

        if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
            return response()->json(['error' => 'Área no asignada'], 403);
        }

        $areaId = $usuario->cuenta->area_id;

        $solicitud = Solicitud::where('id', $id)
            ->where('area_destino_id', $areaId)
            ->with(['usuario', 'areaDestino'])
            ->first();

        if (!$solicitud) {
            return response()->json(['error' => 'Solicitud no encontrada'], 404);
        }

        return response()->json([
            'id' => $solicitud->id,
            'folio' => $solicitud->folio,
            'usuario' => $solicitud->usuario->nombre . ' ' . $solicitud->usuario->apellido_paterno,
            'area' => $solicitud->areaDestino->nombre,
            'tipo_solicitud' => $solicitud->tipo_solicitud,
            'descripcion' => $solicitud->descripcion,
            'estado' => $solicitud->getEstadoTexto(),
            'es_urgente' => $solicitud->es_urgente,
            'fecha_elaboracion' => $solicitud->fecha_elaboracion ? $solicitud->fecha_elaboracion->format('d/m/Y') : 'N/A',
            'fecha_creacion' => $solicitud->created_at->format('d/m/Y H:i'),
            'imagen' => $solicitud->imagen ? asset('storage/' . $solicitud->imagen) : null
        ]);
    }

    public function actualizarEstado(Request $request, $id)
    {
        try {
            $usuario = Auth::user();

            if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Área no asignada'
                ], 403);
            }

            $areaId = $usuario->cuenta->area_id;

            $request->validate([
                'estado' => 'required|in:pendiente,en_proceso,atendida'
            ]);

            $solicitud = Solicitud::where('id', $id)
                ->where('area_destino_id', $areaId)
                ->first();

            if (!$solicitud) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Solicitud no encontrada'
                ], 404);
            }

            $solicitud->estado = $request->estado;
            $solicitud->save();

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente',
                'nuevo_estado' => $solicitud->getEstadoTexto()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }

    public function firmarSolicitud(Request $request, $id)
    {
        try {
            $usuario = Auth::user();

            if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Área no asignada'
                ], 403);
            }

            if (!$usuario->cuenta->firma_url) {
                return response()->json([
                    'success' => false, 
                    'message' => 'No tienes firma configurada'
                ], 400);
            }

            $areaId = $usuario->cuenta->area_id;

            $solicitud = Solicitud::where('id', $id)
                ->where('area_destino_id', $areaId)
                ->where('estado', 'atendida')
                ->first();

            if (!$solicitud) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Solicitud no encontrada o no está atendida'
                ], 404);
            }

            // Aquí agregarías la lógica para guardar la firma del encargado
            // $solicitud->firma_encargado = $usuario->cuenta->firma_url;
            // $solicitud->fecha_firma = now();
            // $solicitud->save();

            return response()->json([
                'success' => true,
                'message' => 'Solicitud firmada correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al firmar: ' . $e->getMessage()
            ], 500);
        }
    }

    // 👇 AQUÍ VA EL NUEVO MÉTODO PARA DESCARGAR PDF
    public function descargarPDF($id)
    {
        $usuario = Auth::user();

        if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
            return redirect()->route('areas.inicio')->with('error', 'Área no asignada');
        }

        $areaId = $usuario->cuenta->area_id;

        $solicitud = Solicitud::where('id', $id)
            ->where('area_destino_id', $areaId)
            ->where('estado', 'atendida')
            ->with(['usuario', 'areaDestino'])
            ->first();

        if (!$solicitud) {
            return redirect()->route('areas.solicitudes_atendidas')->with('error', 'Solicitud no encontrada');
        }

        // Obtener encabezado y pie de página del supervisor (de configuración)
        $configuracion = Configuracion::first(); // Ajusta según tu modelo
        $encabezado = $configuracion->encabezado ?? null;
        $piePagina = $configuracion->pie_pagina ?? null;

        $pdf = PDF::loadView('pdf.solicitud_atendida', compact('solicitud', 'encabezado', 'piePagina'));
        
        return $pdf->download("Solicitud_{$solicitud->folio}.pdf");
    }

    public function atender(Request $request)
    {
        $solicitudId = $request->query('id');
        $solicitud = null;

        if ($solicitudId) {
            $usuario = Auth::user();

            if (!$usuario->cuenta || !$usuario->cuenta->area_id) {
                return redirect()->route('areas.inicio')->with('error', 'Área no asignada');
            }

            $areaId = $usuario->cuenta->area_id;

            $solicitud = Solicitud::where('id', $solicitudId)
                ->where('area_destino_id', $areaId)
                ->with(['usuario', 'areaDestino'])
                ->first();

            if (!$solicitud) {
                return redirect()->route('areas.solicitudes_prioritarias')->with('error', 'Solicitud no encontrada');
            }
        }

        return view('areas.atender', compact('solicitud'));
    }

    public function solicitudes()
    {
        return view('areas.solicitudes');
    }

    public function atendidas()
    {
        $usuario = Auth::user();
        $areaId = $usuario->cuenta->area_id;

        $solicitudesAtendidas = Solicitud::where('area_destino_id', $areaId)
            ->where('estado', 'atendida')
            ->with(['usuario', 'areaDestino'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('areas.solicitudes_atendidas', compact('solicitudesAtendidas'));
    }

    public function recibidas()
    {
        $usuario = Auth::user();
        $areaId = $usuario->cuenta->area_id;

        $solicitudesRecibidas = Solicitud::where('area_destino_id', $areaId)
            ->where('es_urgente', false)
            ->whereIn('estado', ['pendiente', 'en_proceso'])
            ->with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('areas.solicitudes_recibidas', compact('solicitudesRecibidas'));
    }

    public function urgentes()
    {
        $usuario = Auth::user();
        $areaId = $usuario->cuenta->area_id;

        $solicitudesPrioritarias = Solicitud::where('area_destino_id', $areaId)
            ->where('es_urgente', true)
            ->with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('areas.solicitudes_prioritarias', compact('solicitudesPrioritarias'));
    }
}