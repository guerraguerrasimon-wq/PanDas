<?php

namespace App\Http\Controllers\Presentation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CatalogoPresentacionController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->check() && ! auth()->user()->isAdmin()) {
            return $this->clientIndex($request);
        }

        [$categories, $active, $products, $q, $priceTop, $priceMax, $order] = $this->catalogData($request);

        return view('presentation.pages.CatalogoPresentacion', [
            'categorias' => $categories, 'categoriaActiva' => $active, 'products' => $products,
            'q' => $q, 'precioTope' => $priceTop, 'precioMax' => $priceMax, 'orden' => $order,
        ]);
    }

    public function clientIndex(Request $request)
    {
        [$categories, $active, $products, $q] = $this->catalogData($request);
        $favoriteIds = auth()->check() && Schema::hasTable('favoritos')
            ? DB::table('favoritos')->where('usuario_id', auth()->id())->pluck('producto_id')->all() : [];

        return view('client.pages.CatalogoCliente', [
            'categorias' => $categories, 'categoriaActiva' => $active, 'products' => $products,
            'q' => $q, 'favoriteIds' => $favoriteIds,
        ]);
    }

    private function catalogData(Request $request): array
    {
        $categories = Schema::hasTable('categorias') ? DB::table('categorias')->orderBy('nombre')->get() : collect();
        foreach ($categories as $category) {
            $category->productos_count = Schema::hasTable('productos')
                ? DB::table('productos')->where('categoria_id', $category->id)->count() : 0;
        }

        $slug = $request->query('categoria');
        $active = $slug ? $categories->first(fn ($category) => Str::slug($category->nombre) === $slug) : null;
        $q = trim((string) $request->query('q', ''));
        $priceMax = $request->integer('precio_max') ?: null;
        $priceTop = Schema::hasTable('productos') ? (int) ceil((float) DB::table('productos')->max('precio_venta')) : 1000;
        $priceTop = max(1000, $priceTop);
        $order = (string) $request->query('orden', 'recomendados');

        $query = Schema::hasTable('productos') ? DB::table('productos') : null;
        if ($query) {
            if (Schema::hasColumn('productos', 'activo')) $query->where('activo', 1);
            if (Schema::hasColumn('productos', 'disponible')) $query->where('disponible', 1);
            if (Schema::hasColumn('productos', 'stock_actual')) $query->where('stock_actual', '>', 0);
            if ($q !== '') $query->where(fn ($w) => $w->where('nombre', 'like', "%{$q}%")
                ->orWhere('descripcion', 'like', "%{$q}%"));
            if ($slug) $active ? $query->where('categoria_id', $active->id) : $query->whereRaw('1 = 0');
            if ($priceMax) $query->where('precio_venta', '<=', $priceMax);
            match ($order) {
                'precio_asc' => $query->orderBy('precio_venta'),
                'precio_desc' => $query->orderByDesc('precio_venta'),
                'nuevos' => Schema::hasColumn('productos', 'creado_en') ? $query->orderByDesc('creado_en') : $query->orderBy('nombre'),
                default => $query->orderBy('nombre'),
            };
            $products = $query->get();
            foreach ($products as $product) {
                $rawImg = $product->imagen_url ?? ($product->imagen ?? null);
                $product->imagen_url = $rawImg
                    ? (Str::startsWith($rawImg, ['http://', 'https://', '/']) ? $rawImg : asset($rawImg))
                    : null;
                $product->categoria = $product->categoria_id && Schema::hasTable('categorias')
                    ? $categories->firstWhere('id', $product->categoria_id) : null;
            }
        } else {
            $products = collect();
        }

        return [$categories, $active, $products, $q, $priceTop, $priceMax, $order];
    }
}
