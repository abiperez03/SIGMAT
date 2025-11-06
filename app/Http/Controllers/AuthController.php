<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;
use App\Models\Cuenta;

class AuthController extends Controller
{
    // ─── REGISTRO ───────────────────────────────
    public function register(Request $request)
    {
        try {
            // Validaciones
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:100',
                'apellido_paterno' => 'required|string|max:100',
                'apellido_materno' => 'required|string|max:100',
                'usuario' => 'required|string|max:50|unique:usuarios,usuario',
                'correo' => 'required|email|max:120|unique:usuarios,correo',
                'password' => 'required|string|min:8|confirmed',
                'rol_id' => 'required|exists:roles,id'
            ], [
                'usuario.unique' => 'Este nombre de usuario ya está en uso',
                'correo.unique' => 'Este correo ya está registrado',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres',
                'password.confirmed' => 'Las contraseñas no coinciden',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Crear usuario
            $usuario = Usuario::create([
                'nombre' => $request->nombre,
                'apellido_paterno' => $request->apellido_paterno,
                'apellido_materno' => $request->apellido_materno,
                'usuario' => $request->usuario,
                'correo' => $request->correo,
                'password' => bcrypt($request->password),
                'rol_id' => $request->rol_id
            ]);

            // ✅ CREAR AUTOMÁTICAMENTE LA CUENTA
            Cuenta::create([
                'usuario_id' => $usuario->id,
                'foto_perfil_url' => null,
                'firma_url' => null,
                'modificar_firma' => true,
                'area_id' => null
            ]);

            // Login automático
            Auth::login($usuario);

            // Redirección según el nombre del rol
            $redirect = $this->redirectBasedOnRole($usuario);

            return response()->json([
                'success' => true,
                'message' => '¡Cuenta creada exitosamente!',
                'redirect' => $redirect
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la cuenta: ' . $e->getMessage()
            ], 500);
        }
    }

    // ─── LOGIN ───────────────────────────────
    public function login(Request $request)
    {
        $usuario = Usuario::where('usuario', $request->usuario)
            ->orWhere('correo', $request->usuario)
            ->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return response()->json([
                'success' => false,
                'errorTitle' => 'Credenciales inválidas',
                'message' => 'El usuario o la contraseña son incorrectos.'
            ], 401);
        }

        // Login
        Auth::login($usuario);

        // Redirección según rol
        $redirect = $this->redirectBasedOnRole($usuario);

        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso.',
            'redirect' => $redirect
        ]);
    }

    /**
     * Redirigir según el rol del usuario
     */
    private function redirectBasedOnRole($usuario)
    {
        if (!$usuario->rol) {
            return route('home');
        }

        // Redirigir según el NOMBRE del rol (no el ID)
        return match ($usuario->rol->nombre) {
            'Usuario' => route('usuario.inicio'),
            'Encargado de área' => route('areas.inicio'), // ✅ CORREGIDO
            'Supervisor general' => route('supervisor.inicio'),
            default => route('home')
        };
    }

    // ─── RECUPERAR CONTRASEÑA ───────────────────────────────
    public function recuperarPassword(Request $request)
    {
        $correo = strtolower($request->correo);
        $usuario = Usuario::where('correo', $correo)->first();

        if (!$usuario) {
            return response()->json([
                'success' => false,
                'message' => 'No existe una cuenta con ese correo.'
            ], 404);
        }

        Mail::raw('Recibimos tu solicitud para restablecer contraseña. Pronto te enviaremos instrucciones.', function ($m) use ($correo) {
            $m->to($correo)->subject('Recuperar contraseña - SIGMAT');
        });

        return response()->json([
            'success' => true,
            'message' => 'Correo de recuperación enviado.'
        ]);
    }

    // ─── LOGOUT ───────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}