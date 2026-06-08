<x-app-layout>

    <div class="page">

        <h1 class="title">Nuevo Platillo</h1>

        <a href="{{ route('platillos.index') }}" class="btn btn-dark">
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

        <form action="{{ route('platillos.store') }}" method="POST">
            @csrf

            <!-- aquí sigue todo tu formulario igual -->

            <div style="margin-bottom:15px;">
                <label class="label">Nombre</label><br>
                <input type="text"
                       name="nombre"
                       class="form-control"
                       required>
            </div>

            <div style="margin-bottom:15px;">
                <label class="label">Descripción</label><br>
                <textarea
                    name="descripcion"
                    class="form-control"
                    rows="3"
                    required></textarea>
            </div>

            <div style="margin-bottom:15px;">
                <label class="label">Precio</label><br>
               <input type="number"
       step="0.01"
       min="0.01"
       name="precio"
       class="form-control"
       required>
            </div>

            <div style="margin-bottom:15px;">
                <label class="label">Categoría</label><br>

                <select name="categoria_id"
                        class="form-control"
                        required>

                    @foreach($categorias as $categoria)

                        <option value="{{ $categoria->id }}">
                            {{ $categoria->categoria }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div style="margin-bottom:20px;">

                <label>

                    <input type="checkbox"
                           name="disponible"
                           checked>

                    Disponible

                </label>

            </div>

            <button type="submit" class="btn">
                Guardar Platillo
            </button>

        </form>

    </div>

</x-app-layout>