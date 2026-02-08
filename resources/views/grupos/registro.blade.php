@extends('layouts.app')

@section('content')
<div class="card shadow p-4">
    <h2 class="mb-4 text-primary">Registrar Nuevo Grupo</h2>
    <form action="#" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Seleccionar Carrera</label>
                <select class="form-select" name="carrera_id" required>
                    <option value="">Seleccione una carrera...</option>
                    @foreach($carreras as $c)
                        <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Grado</label>
                <select class="form-select" name="grado_id" required>
                    @foreach($grados as $g)
                        <option value="{{ $g->id }}">{{ $g->numero }}° Semestre</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Turno</label>
                <select class="form-select" name="turno_id" required>
                    @foreach($turnos as $t)
                        <option value="{{ $t->id }}">{{ $t->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-success mt-3">Guardar Grupo</button>
        <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Volver</a>
    </form>
</div>
@endsection
