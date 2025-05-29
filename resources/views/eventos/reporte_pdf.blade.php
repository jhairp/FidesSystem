<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Eventos</title>
    @include('components.styles.reportes')
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ public_path('backend/assets/images/logo/fondo_encabezado.jpg') }}"
             alt="Encabezado"
             style="width: 100%; max-height: 90px;">
    </div>

    <header>
        <h2>REPORTE DE EVENTOS</h2>
        <div class="fecha">Fecha de generación: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
    </header>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Detalle</th>
                <th>Usuario</th>
                <th>Parroquia</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($eventos as $evento)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($evento->fecha_eve)->format('d/m/Y') }}</td>
                    <td>{{ $evento->hora_eve }}</td>
                    <td>{{ ucfirst($evento->tipo_eve) }}</td>
                    <td>{{ ucfirst($evento->estado) }}</td>
                    <td>{{ $evento->detalle }}</td>
                    <td>{{ $evento->usuario->nombre_completo ?? '-' }}</td>
                    <td>{{ $evento->parroquia->nom_par ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Total de registros: {{ count($eventos) }}</p>
</body>
</html>
