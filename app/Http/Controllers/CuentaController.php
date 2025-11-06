<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\Cuenta;
use App\Models\Area;

class CuentaController extends Controller
{
    // Mostrar vista de cuenta según el rol
    public function index()
    {
        $usuario = Auth::user();
        $cuenta = $usuario->cuenta;
        $areas = Area::all(); // Para el select de áreas

        // ✅ Detectar vista según el rol del usuario
        $vista = match ($usuario->rol_id) {
            1 => 'usuario.cuenta',      // Usuario normal
            2 => 'areas.cuenta',         // Encargado de área
            3 => 'supervisor.cuenta',    // Supervisor
            default => 'usuario.cuenta'
        };

        return view($vista, compact('usuario', 'cuenta', 'areas'));
    }

    // Subir firma
    public function subirFirma(Request $request)
    {
        try {
            $request->validate([
                'firma' => 'required|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $usuario = Auth::user();
            $cuenta = $usuario->cuenta;

            // Si ya tiene firma, eliminar la anterior
            if ($cuenta->firma_url && Storage::disk('public')->exists($cuenta->firma_url)) {
                Storage::disk('public')->delete($cuenta->firma_url);
            }

            // Guardar nueva firma
            $path = $request->file('firma')->store('firmas', 'public');

            $cuenta->update([
                'firma_url' => $path,
                'modificar_firma' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Firma guardada exitosamente',
                'firma_url' => Storage::url($path)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir la firma: ' . $e->getMessage()
            ], 500);
        }
    }

    // Eliminar firma
    public function eliminarFirma()
    {
        try {
            $usuario = Auth::user();
            $cuenta = $usuario->cuenta;

            if ($cuenta->firma_url && Storage::disk('public')->exists($cuenta->firma_url)) {
                Storage::disk('public')->delete($cuenta->firma_url);
            }

            $cuenta->update([
                'firma_url' => null,
                'modificar_firma' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Firma eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la firma'
            ], 500);
        }
    }

    // Subir foto de perfil
    public function subirFotoPerfil(Request $request)
    {
        try {
            $request->validate([
                'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            $usuario = Auth::user();
            $cuenta = $usuario->cuenta;

            // Si ya tiene foto, eliminar la anterior
            if ($cuenta->foto_perfil_url && Storage::disk('public')->exists($cuenta->foto_perfil_url)) {
                Storage::disk('public')->delete($cuenta->foto_perfil_url);
            }

            // Guardar nueva foto
            $path = $request->file('foto')->store('fotos_perfil', 'public');

            $cuenta->update([
                'foto_perfil_url' => $path
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto de perfil actualizada',
                'foto_url' => Storage::url($path)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir la foto'
            ], 500);
        }
    }

    // Asignar área (solo para encargados)
    public function asignarArea(Request $request)
    {
        try {
            $request->validate([
                'area_id' => 'required|exists:areas,id'
            ]);

            $usuario = Auth::user();

            // Verificar que sea encargado de área
            if ($usuario->rol_id != 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo los encargados de área pueden asignarse un área'
                ], 403);
            }

            $cuenta = $usuario->cuenta;
            $cuenta->update([
                'area_id' => $request->area_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Área asignada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al asignar área'
            ], 500);
        }
    }

    public function actualizarDatos(Request $request)
    {
        try {
            // Validaciones base
            $rules = [
                'nombre' => 'required|string|max:100',
                'apellido_paterno' => 'required|string|max:100',
                'apellido_materno' => 'required|string|max:100',
                'usuario' => 'required|string|max:50|unique:usuarios,usuario,' . Auth::id(),
                'correo' => 'required|email|max:120|unique:usuarios,correo,' . Auth::id()
            ];

            // Si se envió password, validarlo
            if ($request->filled('password')) {
                $rules['password'] = 'min:8';
            }

            $request->validate($rules);

            $usuarioAuth = Auth::user();

            // Datos a actualizar
            $datosActualizar = [
                'nombre' => $request->nombre,
                'apellido_paterno' => $request->apellido_paterno,
                'apellido_materno' => $request->apellido_materno,
                'usuario' => $request->usuario,
                'correo' => $request->correo
            ];

            // Solo actualizar password si se envió
            if ($request->filled('password')) {
                $datosActualizar['password'] = Hash::make($request->password);
            }

            $usuarioAuth->update($datosActualizar);

            return response()->json([
                'success' => true,
                'message' => 'Datos actualizados correctamente'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación: ' . implode(', ', $e->validator->errors()->all())
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar los datos: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cambiarPassword(Request $request)
    {
        try {
            $request->validate([
                'password_actual' => 'required',
                'password_nueva' => 'required|min:8'
            ]);

            $usuario = Auth::user();

            // Verificar que la contraseña actual sea correcta
            if (!Hash::check($request->password_actual, $usuario->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'La contraseña actual es incorrecta'
                ], 401);
            }

            // Actualizar contraseña
            $usuario->update([
                'password' => Hash::make($request->password_nueva)
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Contraseña actualizada correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar la contraseña'
            ], 500);
        }
    }
}
