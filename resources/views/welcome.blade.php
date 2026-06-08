<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta Taberna Cocina</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div style="
        min-height:100vh;
        background:#FAFAF7;
        display:flex;
        align-items:center;
        justify-content:center;
        padding:40px;
    ">

        <div style="
            max-width:900px;
            width:100%;
            background:white;
            border-radius:22px;
            padding:60px;
            box-shadow:0 8px 25px rgba(0,0,0,.12);
            border-top:8px solid #3A5A40;
            text-align:center;
        ">

            <h1 style="
                color:#3A5A40;
                font-size:60px;
                font-weight:bold;
                margin-bottom:15px;
            ">
                Alta Taberna Cocina
            </h1>

            <p style="
                font-size:22px;
                color:#2D4731;
                margin-bottom:35px;
            ">
                Sabores auténticos, servicio elegante y órdenes al instante.
            </p>

            <a href="{{ route('menu') }}" class="btn">
                Ver Menú
            </a>

            <a href="{{ route('login') }}" class="btn btn-dark" style="margin-left:10px;">
                Iniciar Sesión
            </a>

        </div>

    </div>
</body>
</html>