<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Solicitud;
use App\Models\Area;

class UsuarioController extends Controller
{
    public function inicio()
    {
        $usuario = Auth::user();
        $totalSolicitudes = Solicitud::where('usuario_id', $usuario->id)->count();
        $areas = Area::all();
        $solicitudesPorArea = [];

        foreach ($areas as $area) {
            $cantidad = Solicitud::where('usuario_id', $usuario->id)->where('area_destino_id', $area->id)->count();
            $solicitudesPorArea[] = ['nombre' => $area->nombre, 'cantidad' => $cantidad];
        }

        $porcentajes = [];
        if ($totalSolicitudes > 0) {
            foreach ($solicitudesPorArea as $data) {
                $porcentajes[] = ['nombre' => $data['nombre'], 'porcentaje' => round(($data['cantidad'] / $totalSolicitudes) * 100)];
            }
        } else {
            foreach ($areas as $area) {
                $porcentajes[] = ['nombre' => $area->nombre, 'porcentaje' => 0];
            }
        }

        $solicitudes = Solicitud::where('usuario_id', $usuario->id)->with('areaDestino')->orderBy('created_at', 'desc')->limit(10)->get();

        return view('usuario.inicio', compact('usuario', 'totalSolicitudes', 'solicitudesPorArea', 'porcentajes', 'solicitudes'));
    }

    public function obtenerSolicitudes(Request $request)
    {
        $usuario = Auth::user();
        $query = Solicitud::where('usuario_id', $usuario->id)->with('areaDestino');

        if ($request->has('estado') && $request->estado != 'todas') {
            $query->where('estado', $request->estado);
        }

        if ($request->has('urgente') && $request->urgente == 'true') {
            $query->where('es_urgente', true);
        }

        if ($request->has('area_id') && $request->area_id != 'todas') {
            $query->where('area_destino_id', $request->area_id);
        }

        if ($request->has('buscar') && !empty($request->buscar)) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('folio', 'LIKE', "%{$buscar}%")->orWhere('descripcion', 'LIKE', "%{$buscar}%")->orWhere('tipo_solicitud', 'LIKE', "%{$buscar}%");
            });
        }

        $orden = $request->get('orden', 'desc');
        $query->orderBy('created_at', $orden);
        $solicitudes = $query->get();

        $data = $solicitudes->map(function ($solicitud) {
            return [
                'id' => $solicitud->id,
                'folio' => $solicitud->folio,
                'tipo_solicitud' => $solicitud->tipo_solicitud,
                'descripcion' => $solicitud->descripcion,
                'area' => $solicitud->areaDestino->nombre,
                'area_id' => $solicitud->area_destino_id,
                'estado' => $solicitud->estado,
                'estado_texto' => $solicitud->getEstadoTexto(),
                'estado_clase' => $solicitud->getEstadoClase(),
                'es_urgente' => $solicitud->es_urgente,
                'fecha_elaboracion' => $solicitud->fecha_elaboracion ? $solicitud->fecha_elaboracion->format('d/m/Y') : 'N/A',
                'fecha_formateada' => $solicitud->getFechaFormateada(),
                'created_at' => $solicitud->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json(['success' => true, 'total' => $solicitudes->count(), 'data' => $data]);
    }

    public function verDetalleSolicitud($id)
    {
        $usuario = Auth::user();
        $solicitud = Solicitud::where('id', $id)->where('usuario_id', $usuario->id)->with('areaDestino')->first();

        if (!$solicitud) {
            return response()->json(['success' => false, 'message' => 'Solicitud no encontrada'], 404);
        }

        $detalle = [
            'id' => $solicitud->id,
            'folio' => $solicitud->folio,
            'tipo_solicitud' => $solicitud->tipo_solicitud,
            'descripcion' => $solicitud->descripcion,
            'area' => $solicitud->areaDestino->nombre,
            'estado' => $solicitud->estado,
            'estado_texto' => $solicitud->getEstadoTexto(),
            'es_urgente' => $solicitud->es_urgente,
            'fecha_elaboracion' => $solicitud->fecha_elaboracion ? $solicitud->fecha_elaboracion->format('d/m/Y') : 'N/A',
            'fecha_creacion' => $solicitud->created_at->format('d/m/Y H:i'),
            'fecha_actualizacion' => $solicitud->updated_at->format('d/m/Y H:i'),
            'imagen' => $solicitud->imagen ? asset('storage/' . $solicitud->imagen) : null,
        ];

        return response()->json(['success' => true, 'data' => $detalle]);
    }
}
