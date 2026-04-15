@extends("layouts.template")

@section("content")
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Menus de Platos con Ingredientes</h4>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <a href="{{ route('menus.create') }}" class="btn btn-info ">Asignar Ingrediente a Plato</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Plato</th>
                                <th>Ingrediente Asignado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menus as $menu)
                            <tr>
                                <td>{{ $menu->id_menu }}</td>
                                <td class="fw-bold">{{ $menu->plato->nombre }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $menu->ingrediente->nombre }}</span>
                                </td>
                                <td>
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('¿Remover este ingrediente del plato?')">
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