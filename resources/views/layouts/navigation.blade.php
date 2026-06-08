<nav x-data="{ open: false }"
     style="
        background:white;
        border-bottom:1px solid #e5e7eb;
        box-shadow:0 2px 8px rgba(0,0,0,.05);
     ">

    <div style="
        max-width:1400px;
        margin:auto;
        padding:0 30px;
        height:80px;
        display:flex;
        justify-content:space-between;
        align-items:center;
    ">

        <!-- LOGO -->
        <div>
            <a href="{{ route('dashboard') }}"
               style="
                text-decoration:none;
                color:#3A5A40;
                font-size:32px;
                font-weight:bold;
               ">
                LC
            </a>
        </div>

        <!-- MENÚ -->
        <div style="
            display:flex;
            gap:40px;
            align-items:center;
        ">

            <a href="{{ route('dashboard') }}"
               style="
                color:#3A5A40;
                text-decoration:none;
                font-weight:600;
               ">
                Dashboard
            </a>

            @if(auth()->user()->role == 'cliente')

                <a href="{{ route('ordenes.index') }}"
                   style="
                    color:#3A5A40;
                    text-decoration:none;
                    font-weight:600;
                   ">
                    Mis Órdenes
                </a>

                <a href="{{ route('ordenes.create') }}"
                   style="
                    color:#3A5A40;
                    text-decoration:none;
                    font-weight:600;
                   ">
                    Nueva Orden
                </a>

            @endif

            @if(auth()->user()->role == 'cocinero')

                <a href="{{ route('ordenes.index') }}"
                   style="
                    color:#3A5A40;
                    text-decoration:none;
                    font-weight:600;
                   ">
                    Panel Cocina
                </a>

                <a href="{{ route('platillos.index') }}"
                   style="
                    color:#3A5A40;
                    text-decoration:none;
                    font-weight:600;
                   ">
                    Platillos
                </a>

                <a href="{{ route('categorias.index') }}"
                   style="
                    color:#3A5A40;
                    text-decoration:none;
                    font-weight:600;
                   ">
                    Categorías
                </a>

            @endif

        </div>

        <!-- USUARIO -->
        <div style="
            display:flex;
            align-items:center;
            gap:20px;
        ">

            <span style="
                color:#3A5A40;
                font-weight:600;
            ">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        style="
                            background:#3A5A40;
                            color:white;
                            border:none;
                            padding:10px 18px;
                            border-radius:8px;
                            cursor:pointer;
                            font-weight:bold;
                        ">
                    Cerrar Sesión
                </button>
            </form>

        </div>

    </div>

</nav>