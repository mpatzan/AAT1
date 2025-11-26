@extends('layouts.app')

@section('title', 'Inicio - Repuestos de Vehiculos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="jumbotron bg-primary text-white p-5 rounded">
            <h1 class="display-4">Bienvenido a AutoRep</h1>
            <p class="lead">Tu tienda de confianza!</p>
            <hr class="my-4">
            <p>Encuentra los mejores repuestos para tu vehículo al mejor precio.</p>
            <a class="btn btn-light btn-lg" href="{{ route('productos') }}" role="button">Ver Productos</a>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Calidad Garantizada</h5>
                <p class="card-text">Todos nuestros repuestos son originales, ademas te damos garantía por tu compra</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Envío Rápido</h5>
                <p class="card-text">Nuestros centros de distribución están estratégicamente ubicados para poder brindarte un envío eficiente</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Atención Personalizada</h5>
                <p class="card-text">Nuestro equipo está listo para ayudarte con cualquier duda que puedas tener, te asesoraremos de la mejor forma.</p>
            </div>
        </div>
    </div>
</div>
@endsection