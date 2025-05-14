<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Parroquias</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Reporte de Parroquias</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Calle</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($parroquias as $parroquia)
                <tr>
                    <td>{{ $parroquia->nom_par }}</td>
                    <td>{{ $parroquia->telefono_par }}</td>
                    <td>{{ $parroquia->ciudad_par }}</td>
                    <td>{{ $parroquia->calle_par }}</td>
                    <td>{{ ucfirst($parroquia->estado_par) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
