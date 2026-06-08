<x-guest-layout>
    <div style="
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        background:#FAFAF7;
        padding:30px;
        font-family:'Lora', serif;
    ">

        <div style="
            width:100%;
            max-width:420px;
            background:white;
            padding:40px;
            border-radius:18px;
            box-shadow:0 8px 25px rgba(0,0,0,.12);
            border-top:8px solid #3A5A40;
        ">

            <h1 style="
                font-family:'Playfair Display', serif;
                color:#3A5A40;
                font-size:42px;
                text-align:center;
                margin-bottom:10px;
            ">
                ALTA TABERNA COCINA
            </h1>

            <p style="
                text-align:center;
                color:#2D4731;
                margin-bottom:30px;
            ">
                Inicio de sesión
            </p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label style="color:#3A5A40; font-weight:bold;">Correo electrónico</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        style="
                            width:100%;
                            margin-top:8px;
                            padding:12px;
                            border:1px solid #D5D5D5;
                            border-radius:8px;
                        ">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div style="margin-top:20px;">
                    <label style="color:#3A5A40; font-weight:bold;">Contraseña</label>
                    <input
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        style="
                            width:100%;
                            margin-top:8px;
                            padding:12px;
                            border:1px solid #D5D5D5;
                            border-radius:8px;
                        ">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div style="margin-top:20px;">
                    <label>
                        <input type="checkbox" name="remember">
                        Recordarme
                    </label>
                </div>

                <button type="submit"
                    style="
                        width:100%;
                        margin-top:25px;
                        background:#3A5A40;
                        color:white;
                        padding:13px;
                        border:none;
                        border-radius:8px;
                        font-weight:bold;
                        cursor:pointer;
                    ">
                    Iniciar Sesión
                </button>


                <div style="text-align:center; margin-top:20px;">
                    <a href="{{ route('register') }}" style="color:#3A5A40;">
                        Crear cuenta
                    </a>
                </div>


                <div style="text-align:center; margin-top:15px;">

    <a href="{{ route('menu') }}"
       class="btn"
       style="
        background:white;
        color:#3A5A40;
        border:2px solid #3A5A40;
       ">
        Ver Menú
    </a>

</div>

                

            </form>
        </div>
    </div>
</x-guest-layout>