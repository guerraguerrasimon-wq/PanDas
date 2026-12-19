<?php

use App\Http\Controllers\Auth\LoginAutenticacionController;
use App\Http\Controllers\Auth\RegistroAutenticacionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Presentation\CatalogoPresentacionController;
use App\Http\Controllers\Presentation\ContactoPresentacionController;
use App\Http\Controllers\Presentation\Ubicaciones_PresentacionController;
use App\Http\Controllers\Admin\PaginasAdministradorController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\Productos_AdministradorController;
use App\Http\Controllers\Admin\Reservaciones_AdministradorController;
use App\Http\Controllers\Client\CustomerAddressController;
use App\Http\Controllers\Client\ConfiguracionCuentaClienteController;
use App\Http\Controllers\Client\PaginasClienteController;
use App\Http\Controllers\Client\PaymentMethodController;
use App\Http\Controllers\Client\ReservacionesClienteController;
use App\Http\Controllers\Client\WalletController;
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

Route::get('/reservaciones/disponibilidad', [ReservacionesClienteController::class, 'availability'])
    ->middleware(['auth', 'cliente'])->name('reservations.availability');
Route::post('/reservaciones', [ReservacionesClienteController::class, 'store'])
    ->middleware(['auth', 'cliente'])->name('reservations.store');

Route::get('/ofertas', [PaginasClienteController::class, 'offers'])
    ->middleware(['auth', 'cliente'])->name('offers.index');

Route::get('/cuenta', [ConfiguracionCuentaClienteController::class, 'index'])
    ->middleware(['auth', 'cliente'])->name('account.show');
Route::get('/cuenta/billetera', [WalletController::class, 'index'])
    ->middleware(['auth', 'cliente'])->name('wallet.index');

Route::post('/logout', [LoginAutenticacionController::class, 'cerrarSesion'])->name('logout');
Route::get('/verificar-correo', fn () => view('auth.VerificacionCorreo'))->name('verification.notice');
Route::get('/confirmacion', fn () => view('auth.ConfirmacionCorreo'))->name('auth.confirmation');

/*
|--------------------------------------------------------------------------
| Rutas del Panel / Funcionalidad
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'cliente'])->group(function () {
    Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/carrito/{cart}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/favoritos/toggle/{product}', fn () => back())->name('favorites.toggle');
    Route::patch('/carrito/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/carrito/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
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
    Route::patch('/reservaciones/{reservation}', [ReservacionesClienteController::class, 'cancel'])->name('reservations.cancel');
    Route::put('/cuenta/perfil', fn () => back()->withErrors(['cuenta' => 'La actualización del perfil todavía no está conectada.']))->name('account.profile');
    Route::post('/cuenta/direcciones', [CustomerAddressController::class, 'store'])->name('account.addresses.store');
    Route::put('/cuenta/direcciones/{address}', [CustomerAddressController::class, 'update'])->name('account.addresses.update');
    Route::patch('/cuenta/direcciones/{address}/principal', [CustomerAddressController::class, 'makePrimary'])->name('account.addresses.main');
    Route::delete('/cuenta/direcciones/{address}', [CustomerAddressController::class, 'destroy'])->name('account.addresses.destroy');
    Route::post('/cuenta/tarjetas', [PaymentMethodController::class, 'beginSetup'])->name('account.cards.store');
    Route::delete('/cuenta/tarjetas/{card}', [PaymentMethodController::class, 'destroy'])->name('account.cards.destroy');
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
    Route::patch('/pedidos/{order}/estado', [OrderAdminController::class, 'updateStatus'])->name('pedidos.estado');
    Route::get('/reservaciones', [PaginasAdministradorController::class, 'reservaciones'])->name('reservaciones.index');
    Route::get('/mesas', [PaginasAdministradorController::class, 'mesas'])->name('mesas.index');
    Route::get('/cupones', [PaginasAdministradorController::class, 'cupones'])->name('cupones.index');
    Route::get('/ventas', [PaginasAdministradorController::class, 'ventas'])->name('ventas.index');
    Route::get('/egresos', [PaginasAdministradorController::class, 'egresos'])->name('egresos.index');

    // Order, reservation, and table actions are connected; remaining forms stay explicitly unavailable.
    Route::patch('/reservaciones/{reservation}', [Reservaciones_AdministradorController::class, 'updateReservation'])->name('reservaciones.actualizar');
    Route::post('/mesas', [Reservaciones_AdministradorController::class, 'storeTable'])->name('mesas.store');
    Route::put('/mesas/{table}', [Reservaciones_AdministradorController::class, 'updateTableDetails'])->name('mesas.update');
    Route::patch('/mesas/{table}/estado', [Reservaciones_AdministradorController::class, 'updateTableStatus'])->name('mesas.estado');

    foreach ([
        ['post', '/inventario/ajuste', 'inventario.ajuste'],
        ['post', '/cupones', 'cupones.store'],
        ['patch', '/cupones/{coupon}/toggle', 'cupones.toggle'], ['post', '/egresos', 'egresos.store'],
        ['delete', '/egresos/{expense}', 'egresos.destroy'],
    ] as [$method, $uri, $name]) {
        Route::match([strtoupper($method)], $uri, fn () => back()->withErrors([
            'general' => 'Esta operación todavía no está conectada.',
        ]))->name($name);
    }
});
