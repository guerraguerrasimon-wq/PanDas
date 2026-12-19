<?php

use App\Http\Controllers\Api\ProductosApiController;
use App\Http\Controllers\Api\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

/*
| Product API uses PANIA's existing Laravel session and administrator role.
| The web middleware supplies the session and CSRF protection; no token system
| or authentication bypass is introduced.
*/
Route::middleware(['web', 'auth', 'administrador'])
    ->prefix('productos')
    ->name('api.productos.')
    ->controller(ProductosApiController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{id}', 'show')->whereNumber('id')->name('show');
        Route::post('/', 'store')->name('store');
        Route::put('/{id}', 'update')->whereNumber('id')->name('update');
        Route::patch('/{id}', 'update')->whereNumber('id')->name('patch');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
    });

Route::post('/webhooks/payments/{provider}', [PaymentWebhookController::class, 'receive'])
    ->middleware('throttle:60,1')
    ->name('payments.webhook');
