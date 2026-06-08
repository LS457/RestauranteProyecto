<x-guest-layout>
    <div style="text-align:center; margin-bottom:25px;">
        <h1 style="color:#3A5A40 !important; font-size:38px; font-weight:bold;">
            Crear Cuenta
        </h1>
        <p style="color:#2D4731;">Alta Taberna Cocina</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div style="margin-bottom:18px;">
            <label class="label">Nombre</label>
            <input class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div style="margin-bottom:18px;">
            <label class="label">Correo electrónico</label>
            <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div style="margin-bottom:18px;">
            <label class="label">Contraseña</label>
            <input class="form-control" type="password" name="password" required>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div style="margin-bottom:18px;">
            <label class="label">Confirmar contraseña</label>
            <input class="form-control" type="password" name="password_confirmation" required>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="btn" style="width:100%; margin-top:10px;">
            Registrarse
        </button>

        <div style="text-align:center; margin-top:18px;">
            <a href="{{ route('login') }}" style="color:#3A5A40;">
                Ya tengo una cuenta
            </a>
        </div>
    </form>
</x-guest-layout>