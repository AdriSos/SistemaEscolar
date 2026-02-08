@extends('layouts.app')

@section('content')
<div class="text-center py-5">
    <h1 class="display-4 mb-4">Bienvenido al Sistema Escolar V3</h1>
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow border-0 p-4">
                <h3>Configuración</h3>
                <p>Gestiona carreras y turnos.</p>
                <a href="{{ url('/configuracion') }}" class="btn btn-dark w-100">Entrar</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-0 p-4">
                <h3>Grupos</h3>
                <p>Registra nuevos grupos escolares.</p>
                <a href="{{ url('/registro-grupos') }}" class="btn btn-primary w-100">Registrar</a>
            </div>
        </div>
    </div>
</div>
@endsection
