@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-10">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Familiares</h4>
            </div>

            <div class="row">
                <div class="mg-auto col-2">
                    <a class="btn btn-info" href="{{route('familiares.create')}}">Agregar</a>
                </div>
            </div>

            <div class="card-body p-4">

                <table class="table table-hover table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Nombre</th>
                            <th>Telefono</th>
                            <th>DNI</th>
                            <th>Parentesco</th>
                            <th>Niño</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($familiares as $familiar)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$familiar->persona->nombre}}</td>
                            <td>{{$familiar->telefono}}</td>
                            <td>{{$familiar->dni}}</td>
                            <td>{{$familiar->parentesco->nombre}}</td>
                            <td>{{$familiar->ninio->persona->nombre}}</td>
                            <td>
                                <form action="{{route('familiares.destroy',$familiar)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('¿Eliminar?')" class="btn btn-danger">
                                        Eliminar
                                    </button>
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

@endsection