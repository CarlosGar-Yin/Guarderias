@extends("layouts.template")

@section("content")

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card shadow-lg border-0">
            <div class="card-header bg-success text-white text-center">
                <h4 class="mb-0">Crear Familiar</h4>
            </div>

            <div class="card-body p-4">

                <form action="{{route('familiares.store')}}" method="POST">
                    @csrf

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
                        <label>Telefono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>DNI</label>
                        <input type="text" name="dni" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Direccion</label>
                        <input type="text" name="direccion" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Parentesco</label>
                        <select name="id_parentesco" class="form-control">
                            @foreach($parentescos as $p)
                                <option value="{{$p->id_parentesco}}">
                                    {{$p->nombre}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Niño</label>
                        <select name="id_ninio" class="form-control">
                            @foreach($ninios as $n)
                                <option value="{{$n->id_ninio}}">
                                    {{$n->persona->nombre}}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-success">Guardar</button>
                    <a href="{{ route('familiares.index') }}" class="btn btn-secondary">Volver</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection