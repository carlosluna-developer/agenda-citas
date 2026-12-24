<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Editar cita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" >
    <link rel="stylesheet" href="{{ asset('styles.css')}}">
</head>
<body>
    <h1>Editar cita</h1>
    <form action="/citas/{{$cita->id}}" method="post">
        @csrf
        @method('PUT')
        <input type="text" name="cliente" value="{{$cita->cliente}}" required>
        <input type="date" name="fecha" value="{{$cita->fecha}}" required>
        <input type="time" name="hora" value="{{substr($cita->hora, 0, 5)}}" required>
        <button type="submit">Guardar cambios</button>
    </form>
    @if ($errors->any())
        <p>{{$errors->first()}}</p>
    @endif

    <a href="/citas">Volver</a>
</body>
</html>