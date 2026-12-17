@extends('layouts.app')
@section('title', 'Editar Producto — TechStore S.A.C.')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">Editar Producto #{{ $producto->id }}</div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Corrige los siguientes errores:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('productos.update', $producto) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="codigo" class="form-label">Código</label>
                            <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $producto->codigo) }}"
                                   class="form-control @error('codigo') is-invalid @enderror">
                        </div>

                        <div class="col-md-8">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}"
                                   class="form-control @error('nombre') is-invalid @enderror">
                        </div>

                        <div class="col-md-6">
                            <label for="categoria" class="form-label">Categoría</label>
                            <select name="categoria" id="categoria" class="form-select @error('categoria') is-invalid @enderror">
                                @foreach (['Laptops', 'Monitores', 'Periféricos', 'Componentes', 'Accesorios', 'Redes'] as $cat)
                                    <option value="{{ $cat }}" @selected(old('categoria', $producto->categoria) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="precio" class="form-label">Precio (S/)</label>
                            <input type="number" step="0.01" name="precio" id="precio" value="{{ old('precio', $producto->precio) }}"
                                   class="form-control @error('precio') is-invalid @enderror">
                        </div>

                        <div class="col-md-3">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', $producto->stock) }}"
                                   class="form-control @error('stock') is-invalid @enderror">
                        </div>

                        <div class="col-md-6">
                            <label for="estado" class="form-label">Estado</label>
                            <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror">
                                @foreach (['Disponible', 'Agotado', 'Inactivo'] as $est)
                                    <option value="{{ $est }}" @selected(old('estado', $producto->estado) === $est)>{{ $est }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning">Actualizar producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection