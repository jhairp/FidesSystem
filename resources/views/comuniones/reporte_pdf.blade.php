<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Primera Comunion</title>
    @include('components.styles.reportes')
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ public_path('backend/assets/images/logo/fondo_encabezado.jpg') }}"
     alt="Encabezado"
     style="width: 100%; max-height: 90px;">    
    </div>
    
    <header>
        <h2>REPORTE DE PRIMERA COMUNION</h2>
        <div class="fecha">Fecha de generación: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
    </header>
    <table>
        <thead>
            <tr>
                <th>Persona</th>
                <th>Capilla</th>
                <th>Libro</th>
                <th>Página</th>
                <th>Partida</th>
                <th>Fecha</th>
                <th>Fecha Nac.</th>
                <th>Presbítero</th>
                <th>Certificador</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sacramentos as $s)
                <tr>
                    <td>{{ $s->persona->nombre_completo }}</td>
                    <td>{{ $s->parroquia->nom_par }}</td>
                    <td>{{ $s->libro->num_lib_lib ?? '-' }}</td>
                    <td>{{ $s->libro->num_pag_lib ?? '-' }}</td>
                    <td>{{ $s->libro->num_par_lib ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($s->fecha_sac)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($s->persona->fecha_nac_per)->format('d/m/Y') }}</td>
                    <td>{{ $s->sacerdoteCelebrante?->miembro?->nombre_completo ?? '-' }}</td>
                    <td>{{ $s->sacerdoteCertificador?->miembro?->nombre_completo ?? '-' }}</td>
                </tr>

            @endforeach
        </tbody>
    </table>
    <p>Total de registros: {{ count($sacramentos) }}</p>
</body>
</html>
