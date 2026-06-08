<x-app-layout>

    <div class="page">

        <h1 class="title"> Categorías</h1>

        <a href="{{ route('categorias.create') }}" class="btn">
             Crear Categoría
        </a>

        <table class="table">

            <tr>
                <th>ID</th>
                <th>Categoría</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>

            @foreach($categorias as $categoria)

            <tr>
                <td>{{ $categoria->id }}</td>
                <td>{{ $categoria->categoria }}</td>
                <td>{{ $categoria->descripcion }}</td>

                <td>
                    <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn">
                        Editar
                    </a>
                </td>
            </tr>

            @endforeach

        </table>

    </div>

</x-app-layout>