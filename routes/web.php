<?php

/**
 * Rutas del Sistema LAAB - Gestión de Laboratorio
 * 
 * Este archivo define todas las rutas del sistema de gestión de laboratorio,
 * incluyendo autenticación, gestión de muestras, reportes y administración.
 * 
 * @author Sistema LAAB
 * @version 1.0
 * @since 2024
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MuestraController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\ExcelDataController;
use App\Http\Controllers\AdminClienteController;
use App\Http\Controllers\ClientePortalController;


// ============================================================================
// RUTAS DE AUTENTICACIÓN (públicas)
// ============================================================================

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Rutas de recuperación de contraseña
Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

// Redirecciones y rutas básicas
Route::redirect('/', '/login');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/usuario/profile', [UserController::class, 'editProfile'])->name('usuario.editProfile');
Route::put('/usuario/update', [UserController::class, 'updateProfile'])->name('usuario.updateProfile');

Route::middleware('auth')->group(function () {
    Route::get('/cliente/panel', [ClientePortalController::class, 'panel'])->name('cliente.panel');
    Route::get('/cliente/muestras/{id}/informe-pdf', [MuestraController::class, 'informePdfCliente'])->name('cliente.muestras.informe.pdf');
});
// ============================================================================
// RUTAS PROTEGIDAS POR AUTENTICACIÓN DE ADMINISTRADOR
// ============================================================================

Route::middleware('admin.auth')->group(function () {
        Route::get('/admin/clientes', [AdminClienteController::class, 'index'])->name('admin.clientes.index');
        // Rutas de administración de usuarios
        Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
        Route::put('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
        Route::delete('/admin/destroy/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
        Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
        Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
        
        // Dashboard principal con gestión de muestras
        Route::get('/admin/dashboard', [MuestraController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/dashboard/estadisticas', [MuestraController::class, 'getEstadisticas'])->name('admin.dashboard.estadisticas');
        
        // Rutas para gestión de muestras (CRUD completo)
        Route::get('/muestras/exportar', [MuestraController::class, 'exportar'])->name('muestras.exportar');
        Route::get('/muestras/{id}/informe', [MuestraController::class, 'informe'])->name('muestras.informe');
        Route::get('/muestras/{id}/informe-pdf', [MuestraController::class, 'informePdf'])->name('muestras.informe.pdf');
        Route::get('/muestras/importar', [MuestraController::class, 'mostrarImportar'])->name('muestras.mostrar-importar');
        Route::post('/muestras/importar', [MuestraController::class, 'importar'])->name('muestras.importar');
        Route::post('/muestras/crear', [MuestraController::class, 'crear'])->name('muestras.crear');
        Route::get('/muestras/{id}', [MuestraController::class, 'show'])->name('muestras.show');
        Route::get('/muestras/{id}/edit', [MuestraController::class, 'edit'])->name('muestras.edit');
        Route::put('/muestras/{id}', [MuestraController::class, 'update'])->name('muestras.update');
        Route::delete('/muestras/{id}', [MuestraController::class, 'destroy'])->name('muestras.destroy');
        Route::post('/muestras/guardar-resultados', [MuestraController::class, 'guardarResultados'])->name('muestras.guardar-resultados');
        Route::get('/muestras/obtener-resultados/{id}', [MuestraController::class, 'obtenerResultados'])->name('muestras.obtener-resultados');
Route::post('/muestras/guardar-cliente', [MuestraController::class, 'guardarCliente'])->name('muestras.guardar-cliente');
Route::get('/muestras/obtener-cliente/{id}', [MuestraController::class, 'obtenerCliente'])->name('muestras.obtener-cliente');
Route::post('/muestras/guardar-desviaciones', [MuestraController::class, 'guardarDesviaciones'])->name('muestras.guardar-desviaciones');
Route::get('/muestras/obtener-desviaciones/{id}', [MuestraController::class, 'obtenerDesviaciones'])->name('muestras.obtener-desviaciones');
Route::post('/muestras/limpiar-datos', [MuestraController::class, 'limpiarDatos'])->name('muestras.limpiar-datos');
Route::post('/muestras/guardar-observaciones', [MuestraController::class, 'guardarObservaciones'])->name('muestras.guardar-observaciones');
Route::get('/muestras/obtener-observaciones/{id}', [MuestraController::class, 'obtenerObservaciones'])->name('muestras.obtener-observaciones');
Route::post('/muestras/guardar-regla-decision', [MuestraController::class, 'guardarReglaDecision'])->name('muestras.guardar-regla-decision');
Route::get('/muestras/obtener-regla-decision/{id}', [MuestraController::class, 'obtenerReglaDecision'])->name('muestras.obtener-regla-decision');
Route::post('/muestras/guardar-version', [MuestraController::class, 'guardarVersion'])->name('muestras.guardar-version');
Route::get('/muestras/obtener-version/{id}', [MuestraController::class, 'obtenerVersion'])->name('muestras.obtener-version');
        
        // Rutas para reportes e informes
        Route::get('/informes', [ReportController::class, 'index'])->name('reports.index');
        
        // Rutas para gestión de archivos Excel
        Route::get('/excel/datos', [ExcelController::class, 'showDataView'])->name('excel.datos');
        Route::get('/excel/importar', [ExcelController::class, 'importData'])->name('excel.importar');
        Route::get('/excel/datos-api', [ExcelController::class, 'getData'])->name('excel.datos-api');
        Route::get('/excel/datos-paginados', [ExcelController::class, 'getDataPaginated'])->name('excel.datos-paginados');
        Route::get('/excel/estadisticas', [ExcelController::class, 'getStatistics'])->name('excel.estadisticas');
        Route::delete('/excel/limpiar', [ExcelController::class, 'clearData'])->name('excel.limpiar');
        
        // Ruta para obtener datos del Excel directamente
        Route::get('/excel/datos-directos', [ExcelDataController::class, 'getExcelData'])->name('excel.datos-directos');
        
        // Ruta para importar archivo Excel desde el explorador
        Route::post('/excel/importar-archivo', [ExcelController::class, 'importarArchivo'])->name('excel.importar-archivo');
});
