@extends('layouts.app')
@section('content')
<div class="card shadow p-4">
    <h2 class="mb-4">Configuración de Catálogos</h2>
    <table class="table table-hover border align-middle">
        <thead class="table-dark">
            <tr><th>Carrera</th><th>Estatus</th><th class="text-center">Acciones</th></tr>
        </thead>
        <tbody>
            @foreach($carreras as $c)
            <tr>
                <td>{{ $c->nombre }}</td>
                <td><span class="badge {{ $c->activo ? 'bg-success' : 'bg-danger' }}">{{ $c->activo ? 'Activo' : 'Inactivo' }}</span></td>
                <td class="text-center">
                    <a href="{{ url('/cambiar-estatus/carreras/'.$c->id.'/0') }}" class="btn btn-sm btn-danger">Inhabilitar</a>
                    <a href="{{ url('/cambiar-estatus/carreras/'.$c->id.'/1') }}" class="btn btn-sm btn-success">Activar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
