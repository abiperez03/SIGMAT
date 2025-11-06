<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\EncargadoController;

// Página principal (login / registro)
Route::get('/', function () {
    return view('index');
})->name('home');

// Ruta GET para login (por si Laravel intenta acceder)
Route::get('/login', function () {
    return redirect()->route('home');
});

// Autenticación (públicas)
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/recuperar-password', [AuthController::class, 'recuperarPassword'])->name('recuperar-password');

// Rutas protegidas (requieren autenticación)
Route::middleware('auth')->group(function () {

    // ===== RUTAS DE USUARIO =====
    Route::prefix('usuario')->name('usuario.')->group(function () {

        // Dashboard de usuario
        Route::get('/', [UsuarioController::class, 'inicio'])->name('inicio');

        // Página para elegir tipo de solicitud
        Route::get('/generar-solicitudes', function () {
            return view('usuario.generar_solicitudes');
        })->name('generar_solicitudes');

        // Formulario de mantenimiento correctivo
        Route::get('/solicitud-mc', [SolicitudController::class, 'create'])->name('solicitud_mc');

        // Guardar solicitud
        Route::post('/solicitudes', [SolicitudController::class, 'store'])->name('solicitudes.store');

        // API para listar solicitudes del usuario - ANTES de las rutas dinámicas
        Route::get('/solicitudes/listar', [UsuarioController::class, 'obtenerSolicitudes'])->name('solicitudes.listar');

        // Ver detalles de una solicitud - ANTES de la ruta dinámica general
        Route::get('/solicitudes/{id}/detalle', [UsuarioController::class, 'verDetalleSolicitud'])->name('solicitudes.detalle');

        // Ver detalles de una solicitud
        Route::get('/solicitudes/{id}', [SolicitudController::class, 'show'])->name('solicitudes.show');

        // Cancelar una solicitud
        Route::delete('/solicitudes/{id}/cancelar', [SolicitudController::class, 'destroy'])->name('solicitudes.destroy');

        // Historial de solicitudes
        Route::get('/historial-solicitudes', [SolicitudController::class, 'index'])->name('historial_solicitudes');

        // Descargar comprobantes
        Route::get('/descargar-comprobantes', function () {
            return view('usuario.descargar_comprobantes');
        })->name('descargar_comprobantes');

        // Notificaciones
        Route::get('/notificaciones', function () {
            return view('usuario.notificaciones');
        })->name('notificaciones');

        // Configuración de usuario
        Route::get('/configuracion', [ConfiguracionController::class, 'indexUsuario'])->name('configuracion');
        Route::get('/configuracion/obtener', [ConfiguracionController::class, 'obtenerConfiguracionUsuario'])->name('configuracion.obtener');
        Route::post('/configuracion/guardar', [ConfiguracionController::class, 'guardarConfiguracionUsuario'])->name('configuracion.guardar');

        // Cuenta de usuario
        Route::get('/cuenta', [CuentaController::class, 'index'])->name('cuenta');

        Route::post('/solicitudes/{id}/firmar', [SolicitudController::class, 'firmarSolicitud'])->name('solicitudes.firmar');
    });

    // ===== RUTAS DE ENCARGADO DE ÁREA =====
    Route::prefix('areas')->name('areas.')->group(function () {

        // Dashboard de encargado
        Route::get('/', [EncargadoController::class, 'inicio'])->name('inicio');

        // API Solicitudes
        Route::get('/estadisticas', [EncargadoController::class, 'obtenerEstadisticas'])->name('estadisticas');
        Route::get('/solicitudes/listar', [EncargadoController::class, 'obtenerSolicitudes'])->name('solicitudes.listar');
        Route::get('/solicitudes/{id}/detalle', [EncargadoController::class, 'verDetalleSolicitud'])->name('solicitudes.detalle');

        // 👇 Descargar PDF - DEBE IR ANTES de actualizar-estado
        Route::get('/solicitudes/{id}/descargar', [EncargadoController::class, 'descargarPDF'])->name('solicitudes.descargar');

        // Cambiar estado (POST)
        Route::post('/solicitudes/{id}/actualizar-estado', [EncargadoController::class, 'actualizarEstado'])->name('solicitudes.actualizarEstado');

        // Firmar solicitud
        Route::post('/solicitudes/{id}/firmar', [EncargadoController::class, 'firmarSolicitud'])->name('solicitudes.firmar');

        // Vistas de solicitudes
        Route::get('/atender', [EncargadoController::class, 'atender'])->name('atender');
        Route::get('/solicitudes', [EncargadoController::class, 'solicitudes'])->name('solicitudes');
        Route::get('/solicitudes-atendidas', [EncargadoController::class, 'atendidas'])->name('solicitudes_atendidas');
        Route::get('/solicitudes-recibidas', [EncargadoController::class, 'recibidas'])->name('solicitudes_recibidas');
        Route::get('/solicitudes-prioritarias', [EncargadoController::class, 'urgentes'])->name('solicitudes_prioritarias');

        // Agenda de mantenimiento preventivo
        Route::get('/agenda-mantenimiento-preventivo', function () {
            return view('areas.agenda_mantenimiento_preventivo');
        })->name('agenda_mantenimiento_preventivo');

        // Generar lista de verificación
        Route::get('/generar-lista-verificacion', function () {
            return view('areas.generar_lista_verificacion');
        })->name('generar_lista_verificacion');

        // Generar programa MP
        Route::get('/generar-programa-mp', function () {
            return view('areas.generar_programa_mp');
        })->name('generar_programa_mp');

        // Programa de mantenimiento preventivo
        Route::get('/programa-mantenimiento-preventivo', function () {
            return view('areas.programa_mantenimiento_preventivo');
        })->name('programa_mantenimiento_preventivo');

        // Reportes
        Route::get('/reportes', function () {
            return view('areas.reportes');
        })->name('reportes');

        // Verificación de infraestructura
        Route::get('/verificacion-infraestructura-equipo', function () {
            return view('areas.verificacion_infraestructura_equipo');
        })->name('verificacion_infraestructura_equipo');

        // Configuración
        Route::get('/configuracion', function () {
            return view('areas.configuracion');
        })->name('configuracion');

        // Cuenta de encargado
        Route::get('/cuenta', [CuentaController::class, 'index'])->name('cuenta');
    });

    // ===== RUTAS DE SUPERVISOR GENERAL =====
    Route::prefix('supervisor')->name('supervisor.')->group(function () {

        // Dashboard
        Route::get('/', [SupervisorController::class, 'inicio'])->name('inicio');

        // Solicitudes - Vista principal de áreas CON DROPDOWNS (SIN PASO INTERMEDIO)
        Route::get('/solicitudes', [SupervisorController::class, 'solicitudes'])->name('solicitudes');

        // Solicitudes por área y tipo (DIRECTO)
        Route::get('/solicitudes/area/{areaId}/recibidas', [SupervisorController::class, 'solicitudesAreaRecibidas'])->name('solicitudes_area_recibidas');
        Route::get('/solicitudes/area/{areaId}/prioritarias', [SupervisorController::class, 'solicitudesAreaPrioritarias'])->name('solicitudes_area_prioritarias');
        Route::get('/solicitudes/area/{areaId}/atendidas', [SupervisorController::class, 'solicitudesAreaAtendidas'])->name('solicitudes_area_atendidas');

        // Descargar PDF de solicitud
        Route::get('/solicitudes/{id}/descargar', [SupervisorController::class, 'descargarPDF'])->name('solicitudes.descargar');

        // API Solicitudes
        Route::get('/solicitudes/listar', [SupervisorController::class, 'obtenerSolicitudes'])->name('solicitudes.listar');
        Route::get('/solicitudes/{id}/detalle', [SupervisorController::class, 'verDetalleSolicitud'])->name('solicitudes.detalle');
        Route::put('/solicitudes/{id}/estado', [SupervisorController::class, 'actualizarEstado'])->name('solicitudes.actualizarEstado');

        // Vistas de solicitudes generales (todas las áreas)
        Route::get('/solicitudes-atendidas', [SupervisorController::class, 'solicitudesAtendidas'])->name('solicitudes_atendidas');
        Route::get('/solicitudes-recibidas', [SupervisorController::class, 'solicitudesRecibidas'])->name('solicitudes_recibidas');
        Route::get('/solicitudes-prioritarias', [SupervisorController::class, 'solicitudesPrioritarias'])->name('solicitudes_prioritarias');

        // Reportes
        Route::get('/reportes', function () {
            return view('supervisor.reportes');
        })->name('reportes');

        // Configuración
        Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion');
        Route::get('/configuracion/obtener', [ConfiguracionController::class, 'obtener'])->name('configuracion.obtener');
        Route::post('/configuracion/guardar', [ConfiguracionController::class, 'guardar'])->name('configuracion.guardar');

        // API de Periodos
        Route::get('/periodos/listar', [ConfiguracionController::class, 'listarPeriodos'])->name('periodos.listar');
        Route::post('/periodos', [ConfiguracionController::class, 'crearPeriodo'])->name('periodos.crear');
        Route::delete('/periodos/{id}', [ConfiguracionController::class, 'eliminarPeriodo'])->name('periodos.eliminar');

        // API de Plantillas
        Route::get('/plantillas/listar', [ConfiguracionController::class, 'listarPlantillas'])->name('plantillas.listar');
        Route::post('/plantillas', [ConfiguracionController::class, 'crearPlantilla'])->name('plantillas.crear');
        Route::put('/plantillas/{id}', [ConfiguracionController::class, 'actualizarPlantilla'])->name('plantillas.actualizar');
        Route::delete('/plantillas/{id}', [ConfiguracionController::class, 'eliminarPlantilla'])->name('plantillas.eliminar');

        // Cuenta de supervisor
        Route::get('/cuenta', [CuentaController::class, 'index'])->name('cuenta');
        Route::post('/actualizar-datos', [CuentaController::class, 'actualizarDatos'])->name('actualizarDatos');

        // Gestión de Áreas
        Route::get('/gestion-areas', [AreaController::class, 'index'])->name('gestion_areas');
        Route::get('/areas/listar', [AreaController::class, 'listar'])->name('areas.listar');
        Route::post('/areas', [AreaController::class, 'store'])->name('areas.store');
        Route::get('/areas/{id}', [AreaController::class, 'show'])->name('areas.show');
        Route::put('/areas/{id}', [AreaController::class, 'update'])->name('areas.update');
        Route::delete('/areas/{id}', [AreaController::class, 'destroy'])->name('areas.destroy');
        Route::get('/areas/{id}/estadisticas', [AreaController::class, 'estadisticas'])->name('areas.estadisticas');

        // Gestión de Roles
        Route::get('/roles/listar', [RolController::class, 'listar'])->name('roles.listar');
        Route::get('/roles/{id}', [RolController::class, 'obtener'])->name('roles.obtener');
        Route::put('/roles/{id}/permisos', [RolController::class, 'actualizarPermisos'])->name('roles.actualizarPermisos');
        Route::put('/roles/{id}/descripcion', [RolController::class, 'actualizarDescripcion'])->name('roles.actualizarDescripcion');
        Route::get('/roles/{id}/estadisticas', [RolController::class, 'estadisticas'])->name('roles.estadisticas');
        Route::get('/permisos/listar', [RolController::class, 'listarPermisos'])->name('permisos.listar');
    });

    // Rutas de cuenta (para todos los roles autenticados)
    Route::prefix('cuenta')->group(function () {
        Route::get('/', [CuentaController::class, 'index'])->name('cuenta');
        Route::post('/actualizar-datos', [CuentaController::class, 'actualizarDatos'])->name('actualizarDatos');
        Route::post('/subir-firma', [CuentaController::class, 'subirFirma'])->name('subirFirma');
        Route::delete('/eliminar-firma', [CuentaController::class, 'eliminarFirma'])->name('eliminarFirma');
        Route::post('/subir-foto', [CuentaController::class, 'subirFotoPerfil'])->name('subirFotoPerfil');
        Route::post('/asignar-area', [CuentaController::class, 'asignarArea'])->name('asignarArea');
        Route::post('/cambiar-password', [CuentaController::class, 'cambiarPassword'])->name('cambiarPassword');
    });

    // Ruta de notificaciones general
    Route::get('/notificaciones', function () {
        return view('notificaciones');
    })->name('notificaciones');
});
