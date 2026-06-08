<x-app-layout>
    <div class="page">

        <h1 class="title"> Platillos</h1>

        <a href="{{ route('platillos.create') }}" class="btn">
             Crear Platillo
        </a>

        <table class="table">

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Disponible</th>
                <th>Acciones</th>
            </tr>

            @foreach($platillos as $platillo)

            <tr>

                <td>{{ $platillo->id }}</td>

                <td>{{ $platillo->nombre }}</td>

                <td>{{ $platillo->descripcion }}</td>

                <td>${{ number_format($platillo->precio,2) }}</td>

                <td>{{ $platillo->categoria->categoria }}</td>

                <td>

                    @if($platillo->disponible)

                        <span style="
                            background:#A3B18A;
                            padding:6px 10px;
                            border-radius:6px;
                        ">
                            Disponible
                        </span>

                    @else

                        <span style="
                            background:#E76F51;
                            color:white;
                            padding:6px 10px;
                            border-radius:6px;
                        ">
                            No disponible
                        </span>

                    @endif

                </td>

                <td>

                    <a href="{{ route('platillos.edit',$platillo->id) }}"
                       class="btn">
                        Editar
                    </a>

                    <form action="{{ route('platillos.destroy',$platillo->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger">
                            Eliminar
                        </button>

                    </form>

                    <form action="{{ route('platillos.disponibilidad',$platillo->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('PUT')

                        <button class="btn btn-dark">

                            {{ $platillo->disponible ? 'Desactivar' : 'Activar' }}

                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </table>

    </div>
</x-app-layout>