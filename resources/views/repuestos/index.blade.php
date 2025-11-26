@extends('layouts.app')

@section('title', 'Administrar Repuestos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Administrar Repuestos</h2>
            <a href="{{ route('repuestos.create') }}" class="btn btn-primary">Nuevo Repuesto</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($repuestos as $repuesto)
                    <tr>
                        <td>{{ $repuesto->id }}</td>
                        <td>
                            @if($repuesto->imagen)
                                <img src="{{ Storage::url($repuesto->imagen) }}" alt="{{ $repuesto->nombre }}" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/50x50" alt="Sin imagen">
                            @endif
                        </td>
                        <td>{{ $repuesto->nombre }}</td>
                        <td>{{ $repuesto->tipo }}</td>
                        <td>${{ number_format($repuesto->precio, 2) }}</td>
                        <td>{{ $repuesto->stock }}</td>
                        <td>{{ date('d/m/Y', strtotime($repuesto->fecha_registro)) }}</td>
                        <td>
                            <a href="{{ route('repuestos.show', $repuesto) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('repuestos.edit', $repuesto) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('repuestos.destroy', $repuesto) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('¿Está seguro de eliminar este repuesto?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $repuestos->links() }}
    </div>
</div>
@endsection