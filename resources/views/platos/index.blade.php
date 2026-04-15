@extends("layouts.template")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Platos</h4>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <a href="{{ route('platos.create') }}" class="btn btn-info ">Nuevo Plato</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre del Plato</th>
                                <th>Precio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($platos as $plato)
                            <tr>
                                <td class="fw-bold">{{ $plato->id_plato }}</td>
                                <td>{{ $plato->nombre }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        ${{ number_format($plato->precio, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <form action="{{ route('platos.destroy', $plato) }}" method="POST" onsubmit="return confirm('¿Borrar este plato?')">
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