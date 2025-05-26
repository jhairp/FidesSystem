<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte Bautizos Pendientes</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h3>Reporte de Bautizos Pendientes</h3>
    <table>
        <thead>
            <tr>
                <th>Persona</th>
                <th>Parroquia</th>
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
