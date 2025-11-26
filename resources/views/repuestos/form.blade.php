@extends('layouts.app')

@section('title', isset($repuesto->id) ? 'Editar Repuesto' : 'Crear Repuesto')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>{{ isset($repuesto->id) ? 'Editar' : 'Crear' }} Repuesto</h3>
            </div>
            <div class="card-body">
                <form action="{{ isset($repuesto->id) ? route('repuestos.update', $repuesto) : route('repuestos.store') }}" 
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($repuesto->id))
                        @method('PUT')
                    @endif
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Repuesto</label>
                        <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" name="nombre" 
                               value="{{ old('nombre', $repuesto->nombre ?? '') }}" required>
                        @error('nombre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-control @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                            <option value="">Seleccione un tipo</option>
                            <option value="Motor" {{ old('tipo', $repuesto->tipo ?? '') == 'Motor' ? 'selected' : '' }}>Motor</option>
                            <option value="Transmisión" {{ old('tipo', $repuesto->tipo ?? '') == 'Transmisión' ? 'selected' : '' }}>Transmisión</option>
                            <option value="Frenos" {{ old('tipo', $repuesto->tipo ?? '') == 'Frenos' ? 'selected' : '' }}>Frenos</option>
                            <option value="Suspensión" {{ old('tipo', $repuesto->tipo ?? '') == 'Suspensión' ? 'selected' : '' }}>Suspensión</option>
                            <option value="Eléctrico" {{ old('tipo', $repuesto->tipo ?? '') == 'Eléctrico' ? 'selected' : '' }}>Eléctrico</option>
                            <option value="Carrocería" {{ old('tipo', $repuesto->tipo ?? '') == 'Carrocería' ? 'selected' : '' }}>Carrocería</option>
                            <option value="Otro" {{ old('tipo', $repuesto->tipo ?? '') == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                        @error('tipo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control @error('precio') is-invalid @enderror" 
                               id="precio" name="precio" 
                               value="{{ old('precio', $repuesto->precio ?? '') }}" required>
                        @error('precio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                               id="stock" name="stock" 
                               value="{{ old('stock', $repuesto->stock ?? '') }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fecha_registro" class="form-label">Fecha de Registro</label>
                        <input type="date" class="form-control @error('fecha_registro') is-invalid @enderror" 
                               id="fecha_registro" name="fecha_registro" 
                               value="{{ old('fecha_registro', isset($repuesto->fecha_registro) ? $repuesto->fecha_registro->format('Y-m-d') : date('Y-m-d')) }}" required>
                        @error('fecha_registro')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="imagen" class="form-label">Imagen (opcional)</label>
                        @if(isset($repuesto->imagen) && $repuesto->imagen)
                            <div class="mb-2">
                                <img src="{{ Storage::url($repuesto->imagen) }}" alt="{{ $repuesto->nombre }}" 
                                     style="width: 100px; height: 100px; object-fit: cover;">
                                <p class="text-muted small">Imagen actual</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('imagen') is-invalid @enderror" 
                               id="imagen" name="imagen" accept="image/*">
                        @error('imagen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ isset($repuesto->id) ? 'Actualizar' : 'Crear' }} Repuesto
                    </button>
                    <a href="{{ route('repuestos.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection