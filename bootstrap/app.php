<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\VerificarAdministrador;
use App\Http\Middleware\VerificarCliente;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Redirecciones base de autenticación y sesión para rutas web
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('home'));
        $middleware->alias([
            'administrador' => VerificarAdministrador::class,
            'cliente' => VerificarCliente::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Si expira el token CSRF (419), vuelve con mensaje claro en sesión
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($request->is('api/*')) {
                $message = match ($e->getStatusCode()) {
                    403 => 'No tienes permiso para realizar esta operación.',
                    404 => 'El recurso solicitado no existe.',
                    419 => 'La sesión expiró. Recarga la página e inténtalo de nuevo.',
                    default => 'No se pudo completar la solicitud.',
                };

                return response()->json(['message' => $message], $e->getStatusCode());
            }

            if ($e->getStatusCode() !== 419) {
                return null;
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tu sesión ha expirado. Recarga la página e inténtalo de nuevo.',
                ], 419);
            }

            return redirect()
                ->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['general' => 'Tu sesión expiró. Por favor, inténtalo de nuevo.']);
        });

        // Asegura redirección limpia al login cuando falta autenticación en peticiones web
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'No autenticado.'], 401);
            }

            return redirect()->guest(route('login'));
        });
    })->create();
