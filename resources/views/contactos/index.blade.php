@extends('layouts.app')

@section('title', 'Lista de Contactos')

@section('content')
<div class="row">
    <div class="col-12">
        <h2>Lista de Contactos</h2>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Teléfono</th>
                        <th>Mensaje</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contactos as $contacto)
                    <tr>
                        <td>{{ $contacto->id }}</td>
                        <td>{{ $contacto->nombre }}</td>
                        <td>{{ $contacto->telefono }}</td>
                        <td>{{ Str::limit($contacto->mensaje, 50) }}</td>
                        <td>{{ $contacto->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('contactos.edit', $contacto) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('contactos.destroy', $contacto) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('¿Está seguro de eliminar este contacto?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $contactos->links() }}
    </div>
</div>
@endsection