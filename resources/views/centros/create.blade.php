@extends("layouts.template")

@section("content")
<div class="card shadow border-0">
    <div class="card-header bg-success text-white">Registrar Centro</div>
    <div class="card-body">
        <form action="{{ route('centros.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Costo</label>
                <input type="number" step="0.01" name="costo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Direccion</label>
                <input type="text" name="direccion" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('centros.index') }}" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>
@endsection