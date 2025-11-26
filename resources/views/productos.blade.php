@extends('layouts.app')

@section('title', 'Productos - Repuestos de Vehiculos')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2>Nuestros Productos</h2>
        <p class="text-muted">Explora nuestra amplia gama de repuestos</p>
    </div>
</div>

<div class="row">
    @forelse($repuestos as $repuesto)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            @if($repuesto->imagen)
                <img src="{{ Storage::url($repuesto->imagen) }}" 
                     alt="{{ $repuesto->nombre }}" 
                     class="card-img-top"
                     style="height: 200px; object-fit: cover;">
            @else
                <img src="https://via.placeholder.com/400x200/e9ecef/6c757d?text=Sin+Imagen" 
                     alt="{{ $repuesto->nombre }}" 
                     class="card-img-top"
                     style="height: 200px; object-fit: cover;">
            @endif
            
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $repuesto->nombre }}</h5>
                <p class="card-text">
                    <span class="badge bg-primary">{{ $repuesto->tipo }}</span>
                </p>
                <p class="card-text text-muted">{{ Str::limit($repuesto->descripcion ?? 'Repuesto de alta calidad para tu vehículo', 80) }}</p>
                
                <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h4 class="text-primary mb-0">${{ number_format($repuesto->precio, 2) }}</h4>
                        <span class="badge bg-success">{{ $repuesto->stock }} disponibles</span>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" onclick="mostrarDetalles({{ $repuesto->id }})">
                            Ver Detalles
                        </button>
                        <button class="btn btn-outline-primary" onclick="solicitarRepuesto({{ $repuesto->id }})">
                            Solicitar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <h4>No hay productos disponibles</h4>
            <p>En este momento no tenemos repuestos en stock.</p>
        </div>
    </div>
    @endforelse
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="d-flex justify-content-center">
            {{ $repuestos->links() }}
        </div>
    </div>
</div>

<!-- Modal para detalles -->
<div class="modal fade" id="detalleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalles del Repuesto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Contenido dinámico -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" onclick="solicitarRepuesto()">Solicitar</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function mostrarDetalles(repuestoId) {
    
    const repuestos = @json($repuestos->keyBy('id'));
    const repuesto = repuestos[repuestoId];
    
    if (repuesto) {
        const contenido = `
            <div class="row">
                <div class="col-md-6">
                    <img src="${repuesto.imagen ? '/storage/' + repuesto.imagen : 'https://via.placeholder.com/300x200'}" 
                         alt="${repuesto.nombre}" class="img-fluid rounded">
                </div>
                <div class="col-md-6">
                    <h4>${repuesto.nombre}</h4>
                    <p><strong>Tipo:</strong> ${repuesto.tipo}</p>
                    <p><strong>Precio:</strong> $${parseFloat(repuesto.precio).toFixed(2)}</p>
                    <p><strong>Stock disponible:</strong> ${repuesto.stock} unidades</p>
                    <p><strong>Fecha de registro:</strong> ${repuesto.fecha_registro}</p>
                    <p><strong>Descripción:</strong> Repuesto de alta calidad y con las especificaciones del fabricante.</p>
                </div>
            </div>
        `;
        
        document.getElementById('modalBody').innerHTML = contenido;
        new bootstrap.Modal(document.getElementById('detalleModal')).show();
    }
}

function solicitarRepuesto(repuestoId = null) {
    if (repuestoId) {
        // Redirigir al formulario de contacto con información del repuesto
        window.location.href = `{{ route('contacto') }}?repuesto_id=${repuestoId}`;
    } else {
        // Si no hay ID, ir al contacto general
        window.location.href = `{{ route('contacto') }}`;
    }
}
</script>
@endpush

@endsection