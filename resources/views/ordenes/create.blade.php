<x-app-layout>

    <div class="page">

        <h1 class="title">Nueva Orden</h1>

        <a href="{{ route('ordenes.index') }}" class="btn btn-dark">
            ← Regresar a mis órdenes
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

        <form action="{{ route('ordenes.store') }}" method="POST">

            @csrf

            <div style="
                display:grid;
                grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
                gap:20px;
                margin-top:20px;
            ">

                @foreach($platillos as $platillo)

                    <div style="
                        background:white;
                        border-radius:12px;
                        padding:20px;
                        box-shadow:0 2px 10px rgba(0,0,0,.1);
                        border-top:6px solid #3A5A40;
                    ">

                        <h2 style="
                            color:#3A5A40;
                            font-size:22px;
                            font-weight:bold;
                        ">
                            {{ $platillo->nombre }}
                        </h2>

                        <p style="margin-top:10px;">
                            {{ $platillo->descripcion }}
                        </p>

                        <p style="
                            margin-top:10px;
                            font-weight:bold;
                            font-size:18px;
                        ">
                            ${{ number_format($platillo->precio, 2) }}
                        </p>

                        <label class="label">
                            Cantidad
                        </label>

                        <br>

                        <input
                            type="number"
                            name="cantidades[{{ $platillo->id }}]"
                            value="{{ old('cantidades.' . $platillo->id, 0) }}"
                            min="0"
                            class="form-control"
                            style="max-width:120px;">

                    </div>

                @endforeach

            </div>

            <br>

            <button type="submit" class="btn">
                Crear Orden
            </button>

        </form>

    </div>

</x-app-layout>