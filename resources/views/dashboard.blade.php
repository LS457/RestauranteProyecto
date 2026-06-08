<x-app-layout>
    <div class="page" style="background:#FAFAF7;">

        <div style="background:#3A5A40; color:white; padding:40px; border-radius:16px; margin-bottom:30px; box-shadow:0 4px 12px rgba(0,0,0,.18); position:relative; overflow:hidden;">
          <h1 style="
    color:white !important;
    font-size:42px;
    font-family:'Playfair Display', serif;
">
    ALTA TABERNA COCINA
</h1>
            <p>Rol actual: {{ auth()->user()->role }}</p>

            <div style="position:absolute; right:50px; top:20px; font-size:120px; opacity:.15;">
                
            </div>
        </div>

        <h2 style="font-size:28px; font-weight:bold; color:#2D4731; margin-bottom:20px;">
            Resumen de Órdenes
        </h2>

        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:20px; margin-bottom:30px;">

            <div style="background:#FFFDF3; padding:25px; border-radius:14px; border-top:6px solid #C9A14A; box-shadow:0 3px 10px rgba(0,0,0,.1);">
                <h3>PENDIENTES </h3>
                <p style="font-size:42px; font-weight:bold;">{{ $pendientes }}</p>
            </div>

            <div style="background:#F3F3F3; padding:25px; border-radius:14px; border-top:6px solid #DDA15E; box-shadow:0 3px 10px rgba(0,0,0,.1);">
                <h3>EN PREPARACIÓN </h3>
                <p style="font-size:42px; font-weight:bold;">{{ $preparacion }}</p>
            </div>

            <div style="background:#EAF3EC; padding:25px; border-radius:14px; border-top:6px solid #3A5A40; box-shadow:0 3px 10px rgba(0,0,0,.1);">
                <h3>LISTAS </h3>
                <p style="font-size:42px; font-weight:bold;">{{ $listas }}</p>
            </div>

        </div>

        <div style="background:white; padding:30px; border-radius:16px; max-width:650px; box-shadow:0 3px 12px rgba(0,0,0,.1);">
            <h2 style="font-size:26px; font-weight:bold; color:#2D4731; margin-bottom:20px;">
                Gráfica de Estados
            </h2>

            @php
                $max = max($pendientes, $preparacion, $listas, 1);
                $wPendientes = ($pendientes / $max) * 100;
                $wPreparacion = ($preparacion / $max) * 100;
                $wListas = ($listas / $max) * 100;
            @endphp

            <p>Pendientes </p>
            <div style="background:#E5E5E5; border-radius:20px; overflow:hidden; margin-bottom:15px;">
                <div style="width:{{ $wPendientes }}%; background:#F4E285; padding:10px; border-radius:20px;">
                    {{ $pendientes }}
                </div>
            </div>

            <p>En preparación </p>
            <div style="background:#E5E5E5; border-radius:20px; overflow:hidden; margin-bottom:15px;">
                <div style="width:{{ $wPreparacion }}%; background:#DDA15E; padding:10px; border-radius:20px;">
                    {{ $preparacion }}
                </div>
            </div>

            <p>Listas </p>
            <div style="background:#E5E5E5; border-radius:20px; overflow:hidden;">
                <div style="width:{{ $wListas }}%; background:#A3B18A; padding:10px; border-radius:20px;">
                    {{ $listas }}
                </div>
            </div>
        </div>

        <br>

    </div>
</x-app-layout>