@extends('layouts.app')
@section('title', 'Inventario de Productos — TechStore S.A.C.')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Gestión de Productos — TechStore S.A.C.</h3>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr>
                            <td>{{ $producto->id }}</td>
                            <td><code>{{ $producto->codigo }}</code></td>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ $producto->categoria }}</td>
                            <td>S/ {{ number_format($producto->precio, 2) }}</td>
                            <td>{{ $producto->stock }}</td>
                            <td>
                                @if ($producto->estado === 'Disponible')
                                    <span class="badge bg-success">{{ $producto->estado }}</span>
                                @elseif ($producto->estado === 'Agotado')
                                    <span class="badge bg-warning text-dark">{{ $producto->estado }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $producto->estado }}</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('productos.destroy', $producto) }}" method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar el producto {{ $producto->nombre }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No hay productos registrados todavía.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection