<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Control de Ingreso/Salida</title>
</head>

<body>

    @if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
    <p style="color: red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('alerta.enviar') }}" method="POST">
        @csrf
        <button type="submit">Enviar</button>
    </form>
    <!--//////////////////////////////////////////////////////////////////////////////////////////////-->
    @if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Teléfono padre</th>
                <th>Estado</th>
                <th>Registrado en Telegram</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnos as $alumno)
            <tr>
                <td>{{ $alumno->nombre }}</td>
                <td>{{ $alumno->telefono_padre }}</td>
                <td>{{ $alumno->estado === 1 ? 'Dentro' : 'Fuera' }}</td>
                <td>{{ $alumno->chat_id_padre ? 'Sí' : 'No registrado' }}</td>
                <td>
                    <form action="{{ route('alerta.marcar', $alumno) }}" method="POST" style="display:inline">
                        @csrf
                        <input type="hidden" name="tipo" value="entrando">
                        <button type="submit">Entrando</button>
                    </form>

                    <form action="{{ route('alerta.marcar', $alumno) }}" method="POST" style="display:inline">
                        @csrf
                        <input type="hidden" name="tipo" value="saliendo">
                        <button type="submit">Saliendo</button>
                    </form>
                </td>
                <td>
                    <img src="{{ route('alumno.qr', $alumno) }}" alt="QR {{ $alumno->nombre }}" width="80">
                    <br>
                    <a href="{{ route('alumno.qr', $alumno) }}" download="pase_{{ $alumno->nombre }}.png">Descargar</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>