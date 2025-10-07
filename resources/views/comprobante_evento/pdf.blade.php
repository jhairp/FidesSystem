<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Reserva</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .container {
            width: 90%;
            margin: 30px auto;
            background-color: #ffffff;
            border: 1px solid #ccc;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            text-transform: uppercase;
            font-size: 20px;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
            border-bottom: 1px solid #ddd;
            padding-bottom: 4px;
        }

        .field {
            margin-bottom: 6px;
        }

        .label {
            font-weight: bold;
            color: #444;
        }

        .value {
            margin-left: 5px;
            color: #222;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #777;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Comprobante de Reserva de Misa</h1>

        <div class="section">
            <div class="field"><span class="label">Código:</span><span class="value">{{ $comprobante->codigo_comprobante }}</span></div>
            <div class="field"><span class="label">Tipo de Misa:</span><span class="value">{{ $comprobante->evento->tipo_eve }}</span></div>
            <div class="field"><span class="label">Fecha:</span><span class="value">{{ \Carbon\Carbon::parse($comprobante->evento->fecha_eve)->format('d/m/Y') }}</span></div>
            <div class="field"><span class="label">Hora:</span><span class="value">{{ $comprobante->evento->hora_eve }}</span></div>
            <div class="field"><span class="label">Detalle:</span><span class="value">{{ $comprobante->evento->detalle }}</span></div>
            <div class="field"><span class="label">Estado del Evento:</span><span class="value">{{ ucfirst($comprobante->evento->estado) }}</span></div>
        </div>

        <div class="footer">
            Este comprobante debe ser presentado al momento del pago.<br>
            Emitido el {{ \Carbon\Carbon::parse($comprobante->fecha_generado)->format('d/m/Y H:i') }}
        </div>
    </div>
</body>
</html>
    