@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4>Lista de Parentescos</h4>
            </div>

            <div class="row">
                <div class="col-2">
                    <a class="btn btn-info" href="{{route('parentescos.create')}}">Agregar</a>
                </div>
            </div>

            <div class="card-body">
                <table class="table table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>No.</th>
                            <th>Nombre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($parentescos as $parentesco)
                        <tr>
                            <td>{{$loop->index+1}}</td>
                            <td>{{$parentesco->nombre}}</td>
                            <td>
                                <form action="{{route('parentescos.destroy',$parentesco)}}" method="POST">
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