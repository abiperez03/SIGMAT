<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Models\Usuario;

class AuthController extends Controller
{
    // ─── REGISTRO ───────────────────────────────
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100|regex:/^[A-Za-zÀ-ÿ\s]+$/',
            'apellido_paterno' => 'required|string|max:100|regex:/^[A-Za-zÀ-ÿ\s]+$/',
            'apellido_materno' => 'required|string|max:100|regex:/^[A-Za-zÀ-ÿ\s]+$/',
            'usuario' => 'required|string|min:3|max:50|unique:usuarios,usuario|regex:/^[A-Za-z0-9._-]+$/',
            'correo' => 'required|email|unique:usuarios,correo',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[\W_]/'
            ],
            'rol_id' => 'required|integer|in:1,2,3'
        ], [
            'password.regex' => 'La contraseña debe tener al menos una mayúscula, una minúscula, un número y un símbolo.'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $usuario = Usuario::create([
            'nombre' => ucfirst(strtolower($request->nombre)),
            'apellido_paterno' => ucfirst(strtolower($request->apellido_paterno)),
            'apellido_materno' => ucfirst(strtolower($request->apellido_materno)),
            'usuario' => $request->usuario,
            'correo' => strtolower($request->correo),
            'password' => Hash::make($request->password),
            'rol_id' => $request->rol_id
        ]);

        // Mapear rol a ruta
        $redirect = match ($usuario->rol_id) {
            1 => '/panel-usuario',
            2 => '/panel-encargado',
            3 => '/panel-supervisor',
            default => '/'
        };

        return response()->json([
            'success' => true,
            'message' => 'Usuario registrado correctamente.',
            'redirect' => $redirect
        ]);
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

        // Redirección según rol
        $redirect = match ($usuario->rol_id) {
            1 => route('usuario.inicio'),
            2 => route('area.inicio'),
            3 => route('supervisor.inicio'),
            default => route('home') // opcional, página principal
        };


        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso.',
            'redirect' => $redirect
        ]);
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
}
