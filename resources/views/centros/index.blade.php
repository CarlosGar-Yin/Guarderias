@extends("layouts.template")

@section("content")
<div class="card shadow border-0">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Centros Registrados</h4>
    </div>
    <div class="card-body">
        <a href="{{ route('centros.create') }}" class="btn btn-info mb-3">Agregar Centro</a>
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Costo</th>
                    <th>Direccion</th> {{-- Columna faltante --}}
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($centros as $centro)
                <tr>
                    <td>{{ $centro->id_centro }}</td>
                    <td>{{ $centro->nombre }}</td>
                    <td>${{ number_format($centro->costo, 2) }}</td>
                    <td>{{ $centro->direccion }}</td>
                    <td>
                        <form action="{{ route('centros.destroy', $centro) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">Borrar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection