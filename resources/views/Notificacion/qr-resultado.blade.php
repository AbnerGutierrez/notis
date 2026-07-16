<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de acceso</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            padding: 50px;
        }

        .mensaje {
            font-size: 1.5rem;
            color: #333;
        }

        .nombre {
            font-weight: bold;
            color: #007bff;
        }

        .hora {
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="mensaje">
        {{ $mensaje }}
        <div class="hora">Hora: {{ now()->format('H:i:s') }}</div>
    </div>
    <p><a href="{{ route('alerta.index') }}">Volver al panel</a></p>
</body>

</html>