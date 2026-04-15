@extends("layouts.template")
@section("content")

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-lg">
            <div class="card-header bg-success text-white text-center">
                <h4>Crear Parentesco</h4>
            </div>

            <div class="card-body">
                <form action="{{route('parentescos.store')}}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <button class="btn btn-success">Guardar</button>
                    <a href="{{ route('parentescos.index') }}" class="btn btn-secondary">Volver</a>
                </form>
            </div>

        </div>

    </div>
</div>
@endsection