<x-app-layout>
    <div class="page">

        <a href="{{ route('ordenes.index') }}" class="btn btn-dark">
            Regresar a órdenes
        </a>

        <br><br>

        <div class="card">

            <h1 class="title">
                Detalle de Orden #{{ $orden->id }}
            </h1>

            <p style="font-size:18px; margin-bottom:20px;">
                <strong>Estado:</strong>

                @if($orden->estado == 'pendiente')
                    <span style="background:#F4E285; padding:6px 10px; border-radius:6px; font-weight:bold;">
                        Pendiente
                    </span>
                @elseif($orden->estado == 'en_preparacion')
                    <span style="background:#DDA15E; color:white; padding:6px 10px; border-radius:6px; font-weight:bold;">
                        En preparación
                    </span>
                @else
                    <span style="background:#A3B18A; padding:6px 10px; border-radius:6px; font-weight:bold;">
                        Lista
                    </span>
                @endif
            </p>

            <table class="table">
                <tr>
                    <th>Platillo</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>

                @foreach($orden->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->platillo->nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>${{ number_format($detalle->precio_unitario, 2) }}</td>
                    <td>${{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </table>

            <h2 style="
                margin-top:25px;
                color:#3A5A40;
                font-size:30px;
                font-weight:bold;
            ">
                Total: ${{ number_format($orden->total, 2) }}
            </h2>

        </div>

    </div>
</x-app-layout>