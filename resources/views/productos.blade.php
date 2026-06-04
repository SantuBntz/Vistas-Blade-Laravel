@extends('layouts.app')
@section('titulo', 'Productos')
@section('contenido')
<h2>Listado de productos</h2>
<p>Estos productos fueron enviados desde la ruta hacia la vista.</p>
@forelse(@if($producto['precio'] > 3000)
    <p>⭐ Producto destacado</p>
@endif)
<div class="producto">
<h3>{{ $producto['nombre'] }}</h3>
<p>Precio: ${{ $producto['precio'] }}</p>
@if($producto['stock'] > 0)
<p class="con-stock">Stock disponible: {{ $producto['stock']
}}</p>
@else
<p class="sin-stock">Sin stock</p>
@endif
</div>
@empty
<p>En este momento no cargamos productos.</p>
@endforelse
@endsection