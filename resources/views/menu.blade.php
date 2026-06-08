<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="page">

        <div style="max-width:1300px; margin:auto;">

            <a href="{{ route('login') }}" class="btn btn-dark">
                Regresar a Login
            </a>

            <br><br>

            <h1 class="title">
                Nuestro Menú
            </h1>

            <div style="
                display:grid;
                grid-template-columns:repeat(3, 1fr);
                gap:30px;
                margin-top:30px;
            ">

                @foreach($platillos as $platillo)

                    <div class="card">

                        <h2 class="subtitle">
                            {{ $platillo->nombre }}
                        </h2>

                        <p style="margin-top:15px;">
                            {{ $platillo->descripcion }}
                        </p>

                        <h3 style="margin-top:20px; color:#3A5A40; font-size:28px; font-weight:bold;">
                            ${{ number_format($platillo->precio, 2) }}
                        </h3>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</body>
</html>