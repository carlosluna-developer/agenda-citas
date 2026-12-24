<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Agenda de citas</title>
</head>
<body>
    <h1>Agenda de citas</h1>
    <ul>
        @foreach ($citas as $cita)
            <li>{{ $cita['cliente']}}: {{ $cita['fecha']}}: {{ $cita['hora']}}</li>
        @endforeach
    </ul>
</body>
</html>