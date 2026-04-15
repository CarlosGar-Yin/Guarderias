@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-10">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Lista de Niños</h4>
            </div>

            <div class="row">
                <div class="col-2">
                    <a class="btn btn-info" href="{{route('ninios.create')}}">Agregar</a>
                </div>
            </div>

            <div class="card-body p-4">

                <table class="table table-hover table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Matricula</th>
                            <th>Nombre</th>
                            <th>Centro</th>
                            <th>Fecha ingreso</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($ninios as $ninio)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$ninio->matricula}}</td>
                            <td>{{$ninio->persona->nombre}}</td>
                            <td>{{$ninio->centro->nombre}}</td>
                            <td>{{$ninio->fecha_ingreso}}</td>
                            <td>
                                <form action="{{route('ninios.destroy',$ninio)}}" method="POST">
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