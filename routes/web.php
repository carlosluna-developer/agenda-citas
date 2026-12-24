<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Cita;
use Illuminate\Support\Facades\Redirect;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/citas', function(){
    $citas = Cita::orderBy('fecha')->orderBy('hora')->get();

    return view('citas', ['citas' => $citas]);
});

Route::post('/citas', function(Request $request){
    $datos = $request->validate([
        'cliente' => 'required|string|max:100',
        'fecha' => 'required|date',
        'hora' => 'required|date_format:H:i'
    ]);

    Cita::create($datos);

    return redirect('/citas');
});

Route::delete('/citas/{cita}', function (Cita $cita){
    $cita -> delete();
    return redirect('/citas');
});
