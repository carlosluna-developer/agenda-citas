<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Agenda de citas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <link rel="stylesheet" href="{{ asset('styles.css')}}">
</head>
<body>
    <h1>Agenda de citas</h1>
    <form action="/citas" method="post">
        @csrf
        <input type="text" name="cliente" placeholder="Nombre del cliente" required>
        <input type="date" name="fecha" required>
        <input type="time" name="hora" required>
        <button type="submit">Guardar cita</button>
    </form>

    @if ($errors->any())
        <p>{{$errors->first()}}</p>
    @endif

    <ul>
        @forelse ( $citas as $cita )
            <li>
                <strong>{{ $cita->cliente}}</strong>
                {{date('d/m/Y', strtotime($cita->fecha))}}
                {{substr($cita->hora, 0, 5)}}
                
                <a href="/citas/{{$cita->id}}/editar">Editar</a>
                
                <form action="/citas/{{$cita->id}}" method="post" style="display:inline" 
                    onsubmit="return confirm('¿Eliminar esta cita?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Eliminar</button>
                </form>
            </li>
        @empty
            <li>No hay citas agendadas</li>
        @endforelse ()
    </ul>
</body>
</html>