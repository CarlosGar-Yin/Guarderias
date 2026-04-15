@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Registrar Niño</h4>
            </div>

            <div class="card-body p-4">

                <form action="{{route('ninios.store')}}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Matricula</label>
                        <input type="text" name="matricula" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Persona</label>
                        <select name="id_persona" class="form-control">
                            @foreach($personas as $persona)
                                <option value="{{$persona->id_persona}}">
                                    {{$persona->nombre}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Centro</label>
                        <select name="id_centro" class="form-control">
                            @foreach($centros as $centro)
                                <option value="{{$centro->id_centro}}">
                                    {{$centro->nombre}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" class="form-control">
                    </div>

                    <button class="btn btn-success">Guardar</button>
                    <a href="{{ route('ninios.index') }}" class="btn btn-secondary">Volver</a>
                </form>

            </div>
        </div>

    </div>
</div>

@endsection