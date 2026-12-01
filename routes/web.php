<?php

use App\Http\Controllers\Auth\LoginAutenticacionController;
use App\Http\Controllers\Auth\RegistroAutenticacionController;
use App\Http\Controllers\Presentation\CatalogoPresentacionController;
use App\Http\Controllers\Presentation\ContactoPresentacionController;
use App\Http\Controllers\Presentation\Ubicaciones_PresentacionController;
use App\Http\Controllers\Admin\PaginasAdministradorController;
use App\Http\Controllers\Admin\Productos_AdministradorController;
use App\Http\Controllers\Client\ConfiguracionCuentaClienteController;
use App\Http\Controllers\Client\PaginasClienteController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas de Presentación (Públicas)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check() || session()->has('rol')) {
        $isAdmin = session('rol') === 'administrador' || (auth()->user()?->isAdmin() ?? false);
        return $isAdmin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('client.dashboard');
    }

    $destacados = Product::with('categoria')
        ->where('activo', true)
        ->orderByDesc('creado_en')
        ->limit(4)
        ->get();

    return view('presentation.pages.InicioPresentacion', compact('destacados'));
})->name('home');

Route::get('/catalogo', [CatalogoPresentacionController::class, 'index'])->name('catalog.index');
Route::get('/catalogo/{product}', fn () => redirect()->route('catalog.index'))->name('catalog.show');
Route::get('/nosotros', fn () => view('presentation.pages.NosotrosPresentacion'))->name('about');
Route::get('/ubicaciones', [Ubicaciones_PresentacionController::class, 'index'])->name('stores.index');
Route::post('/ubicaciones/sugerir', fn () => back()->withErrors(['sugerencia' => 'El envío de sugerencias todavía no está conectado.']))->name('stores.suggest');
Route::get('/contacto', [ContactoPresentacionController::class, 'index'])->name('contact.index');
Route::post('/contacto', fn () => back()->withErrors(['contacto' => 'El envío de mensajes todavía no está conectado.']))->name('contact.store');

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginAutenticacionController::class, 'mostrarFormulario'])->name('login');
    Route::post('/login', [LoginAutenticacionController::class, 'iniciarSesion'])->name('login.procesar');

    Route::get('/register', fn () => view('auth.RegistroAutenticacion'))->name('register');
    Route::post('/register', [RegistroAutenticacionController::class, 'register'])->name('register.procesar');

    Route::get('/recuperar-password', fn () => view('auth.RecuperarContrasena'))->name('password.request');
    Route::post('/recuperar-password', fn () => back())->name('password.email');

    Route::get('/nueva-password/{token?}', fn (?string $token = null) => view('auth.NuevaContrasena', [
        'token' => $token, 'email' => request('email'),
    ]))->name('password.reset');
    Route::post('/nueva-password', fn () => redirect()->route('login'))->name('password.update');
});

Route::get('/cliente/inicio', [PaginasClienteController::class, 'dashboard'])
    ->middleware('auth')->name('client.dashboard');

Route::get('/reservaciones', [PaginasClienteController::class, 'reservations'])
    ->middleware(['auth', 'cliente'])->name('reservations.index');

Route::post('/reservaciones', fn () => back()->withErrors([
    'reserva' => 'La opción para guardar reservaciones todavía no está conectada.',
]))->middleware(['auth', 'cliente'])->name('reservations.store');

Route::get('/ofertas', [PaginasClienteController::class, 'offers'])
    ->middleware(['auth', 'cliente'])->name('offers.index');

Route::get('/cuenta', [ConfiguracionCuentaClienteController::class, 'index'])
    ->middleware(['auth', 'cliente'])->name('account.show');

Route::post('/logout', [LoginAutenticacionController::class, 'cerrarSesion'])->name('logout');
Route::get('/verificar-correo', fn () => view('auth.VerificacionCorreo'))->name('verification.notice');
Route::get('/confirmacion', fn () => view('auth.ConfirmacionCorreo'))->name('auth.confirmation');

/*
|--------------------------------------------------------------------------
| Rutas del Panel / Funcionalidad
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'cliente'])->group(function () {
    Route::post('/carrito/agregar/{product}', fn () => back())->name('cart.add');
    Route::delete('/carrito/{cart}', fn () => back())->name('cart.remove');
    Route::post('/favoritos/toggle/{product}', fn () => back())->name('favorites.toggle');
    Route::patch('/carrito/{cart}', fn () => back()->withErrors(['carrito' => 'La actualización de cantidades todavía no está conectada.']))->name('cart.update');
    Route::post('/carrito/checkout', fn () => back()->withErrors(['carrito' => 'La creación de pedidos todavía no está conectada.']))->name('cart.checkout');
    Route::post('/favoritos/agregar-todos', fn () => back()->withErrors(['favoritos' => 'Esta acción todavía no está conectada.']))->name('favorites.addAll');
    Route::match(['post', 'put'], '/perfil', fn () => back())->name('profile.update');

    Route::get('/dashboard', fn () => redirect()->route('home'))->name('dashboard');
    Route::get('/configuracion', fn () => redirect()->route('account.show'))->name('settings.index');
    Route::post('/configuracion', fn () => back())->name('settings.update');
});

/*
| Client page routes. The page screens are connected; operations without a
| backing table or implementation remain deliberately unavailable.
*/
Route::middleware(['auth', 'cliente'])->group(function () {
    Route::get('/panel/catalogo', [CatalogoPresentacionController::class, 'clientIndex'])->name('panel.catalog');
    Route::get('/carrito', [PaginasClienteController::class, 'cart'])->name('cart.index');
    Route::get('/favoritos', [PaginasClienteController::class, 'favorites'])->name('favorites.index');
    Route::get('/pedidos', [PaginasClienteController::class, 'orders'])->name('orders.index');
    Route::get('/pedidos/{order}', fn () => redirect()->route('orders.index'))->name('orders.show');
    Route::get('/perfil', fn () => redirect()->route('account.show'))->name('profile.show');
    Route::match(['post', 'put'], '/perfil', fn () => back()->withErrors(['general' => 'La actualización del perfil todavía no está conectada.']))->name('profile.update');
    Route::patch('/reservaciones/{reservation}', fn () => back()->withErrors(['reserva' => 'La cancelación todavía no está conectada.']))->name('reservations.cancel');
    Route::put('/cuenta/perfil', fn () => back()->withErrors(['cuenta' => 'La actualización del perfil todavía no está conectada.']))->name('account.profile');
    Route::post('/cuenta/direcciones', fn () => back()->withErrors(['cuenta' => 'El guardado de direcciones todavía no está conectado.']))->name('account.addresses.store');
    Route::patch('/cuenta/direcciones/{address}/principal', fn () => back())->name('account.addresses.main');
    Route::delete('/cuenta/direcciones/{address}', fn () => back())->name('account.addresses.destroy');
    Route::post('/cuenta/tarjetas', fn () => back())->name('account.cards.store');
    Route::delete('/cuenta/tarjetas/{card}', fn () => back())->name('account.cards.destroy');
    Route::put('/cuenta/facturacion', fn () => back())->name('account.billing');
    Route::put('/cuenta/notificaciones', fn () => back())->name('account.notifications');
    Route::post('/cuenta/cerrar-sesiones', fn () => back())->name('account.logoutAll');
});

/* Admin visualization routes. Role middleware is registered in bootstrap/app.php. */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'administrador'])->group(function () {
    Route::get('/', [PaginasAdministradorController::class, 'dashboard'])->name('dashboard');
    Route::get('/productos', [PaginasAdministradorController::class, 'productos'])->name('productos.index');
    Route::post('/productos', [Productos_AdministradorController::class, 'store'])->name('productos.store');
    Route::match(['put', 'patch'], '/productos/{product}', [Productos_AdministradorController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{product}', [Productos_AdministradorController::class, 'destroy'])->name('productos.destroy');
    Route::patch('/productos/{product}/toggle', [Productos_AdministradorController::class, 'toggle'])->name('productos.toggle');
    Route::get('/inventario', [PaginasAdministradorController::class, 'inventario'])->name('inventario.index');
    Route::get('/pedidos', [PaginasAdministradorController::class, 'pedidos'])->name('pedidos.index');
    Route::get('/reservaciones', [PaginasAdministradorController::class, 'reservaciones'])->name('reservaciones.index');
    Route::get('/mesas', [PaginasAdministradorController::class, 'mesas'])->name('mesas.index');
    Route::get('/cupones', [PaginasAdministradorController::class, 'cupones'])->name('cupones.index');
    Route::get('/ventas', [PaginasAdministradorController::class, 'ventas'])->name('ventas.index');
    Route::get('/egresos', [PaginasAdministradorController::class, 'egresos'])->name('egresos.index');

    // Action endpoints are named so the existing forms render; business operations remain out of scope.
    foreach ([
        ['post', '/inventario/ajuste', 'inventario.ajuste'], ['patch', '/pedidos/{order}/estado', 'pedidos.estado'],
        ['patch', '/reservaciones/{reservation}', 'reservaciones.actualizar'], ['post', '/mesas', 'mesas.store'],
        ['patch', '/mesas/{table}/estado', 'mesas.estado'], ['post', '/cupones', 'cupones.store'],
        ['patch', '/cupones/{coupon}/toggle', 'cupones.toggle'], ['post', '/egresos', 'egresos.store'],
        ['delete', '/egresos/{expense}', 'egresos.destroy'],
    ] as [$method, $uri, $name]) {
        Route::match([strtoupper($method)], $uri, fn () => back()->withErrors([
            'general' => 'Esta operación todavía no está conectada.',
        ]))->name($name);
    }
});
