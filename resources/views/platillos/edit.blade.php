<x-app-layout>

    <div class="page">

        <h1 class="title">Editar Platillo</h1>

        <a href="{{ route('platillos.index') }}" class="btn btn-dark">
            Regresar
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

        <div class="card">

            <form action="{{ route('platillos.update', $platillo->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">

                    <label class="label">Nombre</label><br>

                    <input
                        type="text"
                        name="nombre"
                        value="{{ old('nombre', $platillo->nombre) }}"
                        class="form-control"
                        required>

                </div>

                <div style="margin-bottom:18px;">

                    <label class="label">Descripción</label><br>

                    <textarea
                        name="descripcion"
                        class="form-control"
                        rows="3"
                        required>{{ old('descripcion', $platillo->descripcion) }}</textarea>

                </div>

                <div style="margin-bottom:18px;">

                    <label class="label">Precio</label><br>

                    <input
                        type="number"
                        step="0.01"
                        min="0.01"
                        name="precio"
                        value="{{ old('precio', $platillo->precio) }}"
                        class="form-control"
                        required>

                </div>

                <div style="margin-bottom:18px;">

                    <label class="label">Categoría</label><br>

                    <select name="categoria_id" class="form-control" required>

                        @foreach($categorias as $categoria)

                            <option
                                value="{{ $categoria->id }}"
                                {{ old('categoria_id', $platillo->categoria_id) == $categoria->id ? 'selected' : '' }}>

                                {{ $categoria->categoria }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div style="margin-bottom:22px;">

                    <label class="label">

                        <input
                            type="checkbox"
                            name="disponible"
                            {{ old('disponible', $platillo->disponible) ? 'checked' : '' }}>

                        Disponible

                    </label>

                </div>

                <button type="submit" class="btn">
                    Guardar Cambios
                </button>

            </form>

        </div>

    </div>

</x-app-layout>