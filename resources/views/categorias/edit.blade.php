<x-app-layout>

    <div class="page">

        <h1 class="title">Editar Categoría</h1>

        <a href="{{ route('categorias.index') }}" class="btn btn-dark">
            ← Regresar
        </a>

        <br><br>

        @if($errors->any())

        <div style="
            background:#FDECEC;
            color:#B42318;
            padding:15px;
            border-radius:8px;
            margin-bottom:20px;
            border:1px solid #F5C2C7;
        ">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        @endif

        <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div style="margin-bottom:15px;">

                <label class="label">Nombre</label>

                <br>

                <input
                    type="text"
                    name="categoria"
                    value="{{ old('categoria', $categoria->categoria) }}"
                    class="form-control"
                    required>

            </div>

            <div style="margin-bottom:20px;">

                <label class="label">Descripción</label>

                <br>

                <textarea
                    name="descripcion"
                    rows="4"
                    class="form-control"
                    required>{{ old('descripcion', $categoria->descripcion) }}</textarea>

            </div>

            <button type="submit" class="btn">
                Guardar Cambios
            </button>

        </form>

    </div>

</x-app-layout>