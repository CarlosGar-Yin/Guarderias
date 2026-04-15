@extends("layouts.template")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Aisgnar Ingrediente a un Plato</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('menus.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Plato</label>
                        <select name="id_plato" class="form-select @error('id_plato') is-invalid @enderror" required>
                            <option value="">-- Seleccione un plato --</option>
                            @foreach($platos as $plato)
                                <option value="{{ $plato->id_plato }}">{{ $plato->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Seleccionar Ingrediente</label>
                        <select name="id_ingrediente" class="form-select @error('id_ingrediente') is-invalid @enderror" required>
                            <option value="">-- Seleccione un ingrediente --</option>
                            @foreach($ingredientes as $ingrediente)
                                <option value="{{ $ingrediente->id_ingrediente }}">{{ $ingrediente->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success px-4">Aisgnar</button>
                        <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Volver</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection