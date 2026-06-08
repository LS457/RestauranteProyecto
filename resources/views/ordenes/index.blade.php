<x-app-layout>
    <div style="
        padding:30px;
        background:#F8F9FA;
        color:#1B1B1B;
        min-height:100vh;
    ">

        @if(auth()->user()->role == 'cocinero')
            <h1 style="
                color:#3A5A40;
                font-size:32px;
                font-weight:bold;
                margin-bottom:10px;
            ">
                Panel de Cocina
            </h1>

            <h3 style="
                color:#DDA15E;
                margin-bottom:20px;
            ">
                Órdenes pendientes: {{ $pendientes }}
            </h3>

        @else

            <h1 style="
                color:#3A5A40;
                font-size:32px;
                font-weight:bold;
                margin-bottom:10px;
            ">
                 Mis Órdenes
            </h1>

            <a href="{{ route('ordenes.create') }}"
               style="
                display:inline-block;
                background:#3A5A40;
                color:white;
                padding:12px 18px;
                border-radius:8px;
                text-decoration:none;
                font-weight:bold;
                margin-bottom:20px;
               ">
                 Nueva Orden
            </a>

        @endif

        <table style="
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,.1);
            border-radius:10px;
            overflow:hidden;
        ">

            <tr style="
                background:#3A5A40;
                color:white;
                text-align:left;
            ">
                <th style="padding:15px;">ID</th>

                @if(auth()->user()->role == 'cocinero')
                    <th style="padding:15px;">Cliente</th>
                @endif

                <th style="padding:15px;">Fecha</th>
                <th style="padding:15px;">Hora</th>
                <th style="padding:15px;">Estado</th>
                <th style="padding:15px;">Total</th>
                <th style="padding:15px;">Detalle</th>

                @if(auth()->user()->role == 'cocinero')
                    <th style="padding:15px;">Acción</th>
                @endif
            </tr>

            @foreach($ordenes as $orden)

            <tr style="border-bottom:1px solid #ddd;">

                <td style="padding:15px;">
                    {{ $orden->id }}
                </td>

                @if(auth()->user()->role == 'cocinero')
                <td style="padding:15px;">
                    {{ $orden->user->name }}
                </td>
                @endif

                <td style="padding:15px;">
                    {{ $orden->created_at->timezone('America/Mexico_City')->format('d/m/Y') }}
                </td>

                <td style="padding:15px;">
                    {{ $orden->created_at->timezone('America/Mexico_City')->format('H:i') }}
                </td>

                <td style="padding:15px;">

                    @if($orden->estado == 'pendiente')

                        <span style="
                            background:#F4E285;
                            padding:8px 12px;
                            border-radius:8px;
                            font-weight:bold;
                        ">
                            Pendiente
                        </span>

                    @elseif($orden->estado == 'en_preparacion')

                        <span style="
                            background:#DDA15E;
                            color:white;
                            padding:8px 12px;
                            border-radius:8px;
                            font-weight:bold;
                        ">
                            En preparación
                        </span>

                    @else

                        <span style="
                            background:#A3B18A;
                            padding:8px 12px;
                            border-radius:8px;
                            font-weight:bold;
                        ">
                            Lista
                        </span>

                    @endif

                </td>

                <td style="padding:15px;">
                    ${{ number_format($orden->total, 2) }}
                </td>

                <td style="padding:15px;">
                    <a href="{{ route('ordenes.show', $orden->id) }}"
                       style="
                        background:#3A5A40;
                        color:white;
                        padding:8px 12px;
                        border-radius:6px;
                        text-decoration:none;
                       ">
                        Ver
                    </a>
                </td>

                @if(auth()->user()->role == 'cocinero')
                <td style="padding:15px;">

                    @if($orden->estado != 'lista')

                        <form action="{{ route('ordenes.estado', $orden->id) }}" method="POST">

                            @csrf
                            @method('PUT')

                            <button type="submit"
                                style="
                                background:#2D4731;
                                color:white;
                                border:none;
                                padding:10px 14px;
                                border-radius:6px;
                                cursor:pointer;
                                font-weight:bold;
                                ">
                                Cambiar Estado
                            </button>

                        </form>

                    @else

                        <span style="
                            color:#3A5A40;
                            font-weight:bold;
                        ">
                            ✔ Terminada
                        </span>

                    @endif

                </td>
                @endif

            </tr>

            @endforeach

        </table>

    </div>
          <script>
    setTimeout(function () {
        window.location.reload(true);
    }, 5000);
</script>

</x-app-layout>