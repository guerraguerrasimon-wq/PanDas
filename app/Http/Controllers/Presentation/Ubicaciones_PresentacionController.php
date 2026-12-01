<?php

namespace App\Http\Controllers\Presentation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Ubicaciones_PresentacionController extends Controller
{
    public function index(Request $request)
    {
        $tiendas = Schema::hasTable('tiendas') ? DB::table('tiendas')->where('activo', 1)->get() : collect();
        foreach ($tiendas as $store) {
            $store->zona = $store->zona ?? $store->ciudad ?? '';
            $store->imagen = $store->imagen ?? null;
            $store->etiqueta = $store->etiqueta ?? null;
        }

        $zonas = $tiendas->groupBy('zona')->map->count();
        $zona = (string) $request->query('zona', '');
        $q = trim((string) $request->query('q', ''));
        if ($zona !== '') $tiendas = $tiendas->where('zona', $zona)->values();
        if ($q !== '') {
            $needle = mb_strtolower($q);
            $tiendas = $tiendas->filter(fn ($store) => str_contains(mb_strtolower($store->nombre.' '.$store->direccion.' '.$store->zona), $needle))->values();
        }

        return view('presentation.pages.UbicacionesPresentacion', compact('tiendas', 'zonas', 'zona', 'q'));
    }
}
