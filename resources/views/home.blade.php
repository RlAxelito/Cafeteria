@extends('master')

@section('title', 'Inicio - Cafetería Culiacán')

@section('content')
    <div class="p-5 mb-5 bg-white rounded-4 shadow-sm border-0 text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge mb-3 px-3 py-2" style="background-color: #f5cea9; color: #c42f02;">
                    Cafeteria de calidad
                </span>
                <h1 class="display-5 fw-bold mb-3">La mejor cafetería de todo Culiacán</h1>
                <p class="lead text-muted mb-4">
                    Tienes que venir y probar nuestros platillos de desayunos, comidas y mucho más...
                </p>
                <a href="#" class="btn btn-cafe btn-lg px-4 shadow-sm btn-secondary">Menu</a>
            </div>
            <div class="col-md-4 text-center d-none d-md-block ">
                 <span style="font-size: 7rem;">☕</span>
            </div>
        </div>
    </div>
        
@endsection 