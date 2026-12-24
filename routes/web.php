<?php

use Illuminate\Support\Facades\Route;
use App\Models\Cita;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/citas', function(){
    $citas = Cita::orderBy('fecha')->orderBy('hora')->get();

    return view('citas', ['citas' => $citas]);
});
