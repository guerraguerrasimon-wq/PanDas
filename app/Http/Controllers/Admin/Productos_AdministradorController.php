<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoRequest;
use App\Models\Product;
use App\Services\ProductoService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

class Productos_AdministradorController extends Controller
{
    public function store(ProductoRequest $request, ProductoService $productos): RedirectResponse
    {
        try {
            $productos->create($request->validated());
            return back()->with('status', 'Producto creado correctamente.');
        } catch (QueryException $exception) {
            report($exception);
            return back()->withInput()->withErrors(['producto' => 'No se pudo guardar el producto. Revisa sus datos y relaciones.']);
        }
    }

    public function update(ProductoRequest $request, int $product, ProductoService $productos): RedirectResponse
    {
        $registro = Product::query()->findOrFail($product);

        try {
            $productos->update($registro, $request->validated());
            return back()->with('status', 'Producto actualizado correctamente.');
        } catch (QueryException $exception) {
            report($exception);
            return back()->withInput()->withErrors(['producto' => 'No se pudo actualizar el producto. Revisa sus datos y relaciones.']);
        }
    }

    public function destroy(int $product, ProductoService $productos): RedirectResponse
    {
        $registro = Product::query()->findOrFail($product);

        try {
            $productos->delete($registro);
            return back()->with('status', 'Producto eliminado correctamente.');
        } catch (QueryException $exception) {
            report($exception);
            return back()->withErrors(['producto' => 'No se pudo eliminar: puede estar relacionado con pedidos u otros registros.']);
        }
    }

    public function toggle(int $product): RedirectResponse
    {
        $registro = Product::query()->findOrFail($product);
        $registro->disponible = ! (bool) $registro->disponible;
        $registro->save();

        return back()->with('status', 'Disponibilidad del producto actualizada.');
    }
}
