<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductoRequest;
use App\Models\Product;
use App\Services\ProductoService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;

class ProductosApiController extends Controller
{
    public function index(): JsonResponse
    {
        $productos = Product::query()
            ->with('categoria')
            ->orderBy('id')
            ->paginate(15);

        return response()->json($productos, 200);
    }

    public function show(int $id): JsonResponse
    {
        $producto = Product::query()->with('categoria')->find($id);

        if (! $producto) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        return response()->json(['data' => $producto], 200);
    }

    public function store(ProductoRequest $request, ProductoService $productos): JsonResponse
    {
        try {
            $producto = $productos->create($request->validated())->load('categoria');

            return response()->json(['data' => $producto], 201);
        } catch (QueryException $exception) {
            return $this->writeError($exception);
        }
    }

    public function update(ProductoRequest $request, int $id, ProductoService $productos): JsonResponse
    {
        $producto = Product::query()->find($id);

        if (! $producto) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        try {
            $producto = $productos->update($producto, $request->validated())->load('categoria');

            return response()->json(['data' => $producto], 200);
        } catch (QueryException $exception) {
            return $this->writeError($exception);
        }
    }

    public function destroy(int $id, ProductoService $productos): JsonResponse
    {
        $producto = Product::query()->find($id);

        if (! $producto) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        try {
            $productos->delete($producto);

            return response()->json(['message' => 'Producto eliminado.'], 200);
        } catch (QueryException $exception) {
            return $this->writeError($exception);
        }
    }

    private function writeError(QueryException $exception): JsonResponse
    {
        if (str_starts_with((string) $exception->getCode(), '23')) {
            return response()->json([
                'message' => 'La operación viola una restricción de datos del producto.',
            ], 409);
        }

        report($exception);

        return response()->json(['message' => 'No se pudo guardar el producto.'], 500);
    }
}
