@extends("layouts.template")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Inventario de Ingredientes</h4>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <a href="{{ route('ingredientes.create') }}" class="btn btn-info ">Registrar Ingrediente</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre del Ingrediente</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ingredientes as $ingrediente)
                            <tr>
                                <td class="fw-bold">{{ $ingrediente->id_ingrediente }}</td>
                                <td>{{ $ingrediente->nombre }}</td>
                                <td>
                                    <form action="{{ route('ingredientes.destroy', $ingrediente) }}" method="POST" onsubmit="return confirm('¿Eliminar ingrediente?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection