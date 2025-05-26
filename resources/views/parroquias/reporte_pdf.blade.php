<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Capillas</title>
    @include('components.styles.reportes')
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ public_path('backend/assets/images/logo/fondo_encabezado.jpg') }}"
     alt="Encabezado"
     style="width: 100%; max-height: 90px;">    
    </div>

    <header>
        <h2>REPORTE DE CAPILLAS</h2>
        <div class="fecha">Fecha de generación: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
    </header>

    <table>
        <thead>
            <tr>
                <th>Capilla</th>
                <th>Parroquia</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Calle</th>
                <th>Estado</th>
                <th>Miembros asignados</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($parroquias as $parroquia)
                <tr>
                    <td>{{ $parroquia->capilla->nombre ?? 'Sin asignar' }}</td>
                    <td>{{ $parroquia->nom_par }}</td>
                    <td>{{ $parroquia->telefono_par }}</td>
                    <td>{{ $parroquia->ciudad_par }}</td>
                    <td>{{ $parroquia->calle_par }}</td>
                    <td style="text-align: center;">{{ ucfirst($parroquia->estado_par) }}</td>
                    <td>
                        @if ($parroquia->miembros->isEmpty())
                            <em>Sin asignar</em>
                        @else
                            <ul>
                                @foreach ($parroquia->miembros as $miembro)
                                    @if ($miembro->usuarios->isNotEmpty())
                                        @foreach ($miembro->usuarios as $usuario)
                                            <li>
                                                {{ $miembro->nom_mie }} {{ $miembro->ape_pat_mie }} {{ $miembro->ape_mat_mie }}
                                                <small>({{ $usuario->rol->nom_rol ?? 'Sin rol' }})</small>
                                            </li>
                                        @endforeach
                                    @else
                                        <li>
                                            {{ $miembro->nom_mie }} {{ $miembro->ape_pat_mie }} {{ $miembro->ape_mat_mie }}
                                            <small>(Sin usuario)</small>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
