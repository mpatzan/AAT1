@extends('layouts.app')

@section('title', 'Ver Repuesto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Detalles del Repuesto</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        @if($repuesto->imagen)
                            <img src="{{ Storage::url($repuesto->imagen) }}" alt="{{ $repuesto->nombre }}" 
                                 class="img-fluid rounded">
                        @else
                            <img src="https://via.placeholder.com/400x300" alt="Sin imagen" class="img-fluid rounded">
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h4>{{ $repuesto->nombre }}</h4>
                        <p><strong>Tipo:</strong> {{ $repuesto->tipo }}</p>
                        <p><strong>Precio:</strong> ${{ number_format($repuesto->precio, 2) }}</p>
                        <p><strong>Stock:</strong> {{ $repuesto->stock }} unidades</p>
                        <p><strong>Fecha de Registro:</strong> {{ $repuesto->fecha_registro->format('d/m/Y') }}</p>
                        <p><strong>Fecha de Creación:</strong> {{ $repuesto->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Última Actualización:</strong> {{ $repuesto->updated_at->format('d/m/Y H:i') }}</p>
                        
                        <div class="mt-4">
                            <a href="{{ route('repuestos.edit', $repuesto) }}" class="btn btn-warning">Editar</a>
                            <a href="{{ route('repuestos.index') }}" class="btn btn-secondary">Volver</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection