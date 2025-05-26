<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Matrimonios</title>
    @include('components.styles.reportes')
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ public_path('backend/assets/images/logo/fondo_encabezado.jpg') }}"
     alt="Encabezado"
     style="width: 100%; max-height: 90px;">    
    </div>
    
    <header>
        <h2>REPORTE DE MATRIMONIOS</h2>
        <div class="fecha">Fecha de generación: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
    </header>
    <table>
        <thead>
            <tr>
                <th>Esposo</th>
                <th>Esposa</th>
                <th>Fecha Matrimonio</th>
                <th>Lugar</th>
                <th>Libro</th>
                <th>Partida</th>
                <th>Parroquia</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($matrimonios as $mat)
                @php $det = $mat->detMats->first(); @endphp
                <tr>
                    <td>{{ $det?->esposo?->nom_per }} {{ $det?->esposo?->ap_pat_per }}</td>
                    <td>{{ $det?->esposa?->nom_per }} {{ $det?->esposa?->ap_pat_per }}</td>
                    <td>{{ \Carbon\Carbon::parse($mat->fecha_sac)->format('d/m/Y') }}</td>
                    <td>{{ $det?->lug_mat_civ_dma ?? '—' }}</td>
                    <td>{{ $det?->lib_mat_civ_dma ?? '—' }}</td>
                    <td>{{ $det?->par_mat_civ_dma ?? '—' }}</td>
                    <td>{{ $mat->parroquia->nom_par ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
