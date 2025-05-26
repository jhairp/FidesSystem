<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Usuarios</title>
    @include('components.styles.reportes') <!-- tu estilo institucional -->
</head>
<body>
    <div style="text-align: center;">
        <img src="{{ public_path('backend/assets/images/logo/fondo_encabezado.jpg') }}"
     alt="Encabezado"
     style="width: 100%; max-height: 90px;">    
    </div>

    <header>
        <h2>REPORTE DE USUARIOS</h2>
        <div class="fecha">Fecha de generación: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
    </header>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Cargo</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->miembro->nom_mie ?? 'N/A' }}</td>
                    <td>{{ $usuario->correo_usu }}</td>
                    <td>{{ $usuario->rol->nom_rol ?? 'N/A' }}</td>
                    <td>{{ ucfirst($usuario->estado_usu) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
