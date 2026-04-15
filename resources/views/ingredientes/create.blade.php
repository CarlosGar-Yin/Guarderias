@extends("layouts.template")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Nuevo Ingrediente</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('ingredientes.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="nombre" class="form-label">Nombre del Ingrediente</label>
                        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" 
                               id="nombre" placeholder="Ej: Tomate" required>
                        @error('nombre')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('ingredientes.index') }}" class="btn btn-outline-secondary">Volver</a>
                        <button type="submit" class="btn btn-success px-4">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection