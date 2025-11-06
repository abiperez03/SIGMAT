<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solicitud;
use App\Models\Area;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupervisorController extends Controller
{
    public function inicio()
    {
        $usuario = Auth::user();

        $totalSolicitudes = Solicitud::count();
        $areas = Area::withCount('solicitudes')->get();

        $estadisticas = [
            'pendientes' => Solicitud::where('estado', 'pendiente')->count(),
            'en_proceso' => Solicitud::where('estado', 'en_proceso')->count(),
            'atendidas' => Solicitud::where('estado', 'atendida')->count(),
        ];

        $solicitudesRecientes = Solicitud::with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('supervisor.inicio', compact(
            'usuario',
            'totalSolicitudes',
            'areas',
            'estadisticas',
            'solicitudesRecientes'
        ));
    }

    public function solicitudes()
    {
        $areas = Area::withCount([
            'solicitudes',
            'solicitudes as solicitudes_recibidas' => function ($query) {
                $query->where('estado', 'pendiente');
            },
            'solicitudes as solicitudes_prioritarias' => function ($query) {
                $query->where('es_urgente', true);
            },
            'solicitudes as solicitudes_atendidas' => function ($query) {
                $query->where('estado', 'atendida');
            }
        ])->get();

        return view('supervisor.solicitudes', compact('areas'));
    }

    public function obtenerSolicitudes(Request $request)
    {
        try {
            $areaId = $request->get('area_id');
            $tipo = $request->get('tipo', 'todas');
            $limit = $request->get('limit', 20);
            $offset = $request->get('offset', 0);

            $query = Solicitud::with(['usuario', 'areaDestino']);

            if ($areaId) {
                $query->where('area_destino_id', $areaId);
            }

            switch ($tipo) {
                case 'recibidas':
                    $query->where('estado', 'pendiente');
                    break;
                case 'prioritarias':
                    $query->where('es_urgente', true);
                    break;
                case 'atendidas':
                    $query->where('estado', 'atendida');
                    break;
            }

            $total = $query->count();

            $solicitudes = $query->orderBy('created_at', 'desc')
                ->skip($offset)
                ->take($limit)
                ->get();

            return response()->json([
                'success' => true,
                'solicitudes' => $solicitudes->map(function ($sol) {
                    return [
                        'id' => $sol->id,
                        'folio' => $sol->folio,
                        'tipo_solicitud' => $sol->tipo_solicitud,
                        'descripcion' => $sol->descripcion,
                        'fecha' => $sol->created_at->format('d/m/Y'),
                        'fecha_relativa' => $sol->getFechaFormateada(),
                        'area' => $sol->areaDestino->nombre ?? 'N/A',
                        'usuario' => $sol->usuario->nombre . ' ' . $sol->usuario->apellido_paterno,
                        'estado' => $sol->estado,
                        'estado_texto' => $sol->getEstadoTexto(),
                        'estado_clase' => $sol->getEstadoClase(),
                        'es_urgente' => $sol->es_urgente,
                        'imagen_url' => $sol->imagen ? asset('storage/' . $sol->imagen) : null,
                        'created_at' => $sol->created_at->toISOString()
                    ];
                }),
                'total' => $total,
                'hasMore' => ($offset + $limit) < $total
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener solicitudes: ' . $e->getMessage()
            ], 500);
        }
    }

    public function verDetalleSolicitud($id)
    {
        try {
            $solicitud = Solicitud::with(['usuario', 'areaDestino'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'solicitud' => [
                    'id' => $solicitud->id,
                    'folio' => $solicitud->folio,
                    'tipo_solicitud' => $solicitud->tipo_solicitud,
                    'descripcion' => $solicitud->descripcion,
                    'estado' => $solicitud->getEstadoTexto(),
                    'estado_valor' => $solicitud->estado,
                    'es_urgente' => $solicitud->es_urgente,
                    'fecha_elaboracion' => $solicitud->fecha_elaboracion ? $solicitud->fecha_elaboracion->format('d/m/Y') : 'N/A',
                    'created_at' => $solicitud->created_at->format('d/m/Y H:i'),
                    'usuario' => [
                        'nombre' => $solicitud->usuario->nombre . ' ' . $solicitud->usuario->apellido_paterno,
                        'correo' => $solicitud->usuario->correo
                    ],
                    'area' => $solicitud->areaDestino->nombre ?? 'N/A',
                    'imagen_url' => $solicitud->imagen ? asset('storage/' . $solicitud->imagen) : null,
                    'firma_url' => $solicitud->firma_solicitante ? asset('storage/' . $solicitud->firma_solicitante) : null
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener la solicitud'
            ], 404);
        }
    }

    public function actualizarEstado(Request $request, $id)
    {
        try {
            $request->validate([
                'estado' => 'required|in:pendiente,en_proceso,atendida'
            ]);

            $solicitud = Solicitud::findOrFail($id);
            $solicitud->update(['estado' => $request->estado]);

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente',
                'solicitud' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar estado'
            ], 500);
        }
    }

    public function solicitudesRecibidas()
    {
        $solicitudesRecibidas = Solicitud::where('es_urgente', false)
            ->whereIn('estado', ['pendiente', 'en_proceso'])
            ->with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('supervisor.solicitudes_recibidas', compact('solicitudesRecibidas'));
    }

    public function solicitudesPrioritarias()
    {
        $solicitudesPrioritarias = Solicitud::where('es_urgente', true)
            ->with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('supervisor.solicitudes_prioritarias', compact('solicitudesPrioritarias'));
    }

    public function solicitudesAtendidas()
    {
        $solicitudesAtendidas = Solicitud::where('estado', 'atendida')
            ->with(['usuario', 'areaDestino'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('supervisor.solicitudes_atendidas', compact('solicitudesAtendidas'));
    }

    public function solicitudesAreaRecibidas($areaId)
    {
        $area = Area::findOrFail($areaId);

        $solicitudesRecibidas = Solicitud::where('area_destino_id', $areaId)
            ->where('es_urgente', false)
            ->whereIn('estado', ['pendiente', 'en_proceso'])
            ->with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('supervisor.solicitudes_recibidas', compact('solicitudesRecibidas', 'area'));
    }

    public function solicitudesAreaPrioritarias($areaId)
    {
        $area = Area::findOrFail($areaId);

        $solicitudesPrioritarias = Solicitud::where('area_destino_id', $areaId)
            ->where('es_urgente', true)
            ->with(['usuario', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('supervisor.solicitudes_prioritarias', compact('solicitudesPrioritarias', 'area'));
    }

    public function solicitudesAreaAtendidas($areaId)
    {
        $area = Area::findOrFail($areaId);

        $solicitudesAtendidas = Solicitud::where('area_destino_id', $areaId)
            ->where('estado', 'atendida')
            ->with(['usuario', 'areaDestino'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('supervisor.solicitudes_atendidas', compact('solicitudesAtendidas', 'area'));
    }

    public function descargarPDF($id)
    {
        // Implementar la lógica de descarga de PDF
        // Por ahora retornamos un mensaje
        return response()->json([
            'message' => 'Función de descarga en desarrollo'
        ]);
    }
}