{{-- Tabla simple. Uso:
  @include('admin.components.TablaAdmin', ['columnas' => ['A','B'], 'filas' => [[ 'x', 'y' ], ...], 'vacio' => 'Sin datos'])
  Cada celda puede contener HTML (usa HtmlString o {!! !!} desde la vista). --}}
<div class="table-wrap">
  <table class="t">
    <thead><tr>@foreach($columnas as $c)<th>{{ $c }}</th>@endforeach</tr></thead>
    <tbody>
      @forelse($filas as $fila)
        <tr>@foreach($fila as $celda)<td>{!! $celda !!}</td>@endforeach</tr>
      @empty
        <tr><td colspan="{{ count($columnas) }}" style="text-align:center;color:var(--muted);padding:30px">{{ $vacio ?? 'Aún no hay registros.' }}</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
