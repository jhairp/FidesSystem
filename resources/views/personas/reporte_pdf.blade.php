<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Personas</title>
    @include('components.styles.reportes')
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ public_path('backend/assets/images/logo/fondo_encabezado.jpg') }}"
     alt="Encabezado"
     style="width: 100%; max-height: 90px;">    
    </div>
    <header>
        <h2>REPORTE DE PERSONAS</h2>
        <div class="fecha">Fecha de generación: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
    </header>

    <!-- Tabla de personas -->
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Fecha de Nacimiento</th>
                <th>CI</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($personas as $persona)
                <tr>
                    <td>{{ $persona->nom_per }}</td>
                    <td>{{ $persona->ap_pat_per }}</td>
                    <td>{{ $persona->ap_mat_per }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($persona->fecha_nac_per)->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}
                    </td>
                    <td>{{ $persona->carnet_per }}</td>
                    <td style="text-align: center;">{{ ucfirst($persona->estado_per) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
