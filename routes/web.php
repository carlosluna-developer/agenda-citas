<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/citas', function(){
    $citas = [
        ['cliente' => 'Ana Perez', 'fecha' => '28 de diciembre', 'hora' => '09:00'],
        ['cliente' => 'Luis Mora', 'fecha' => '29 de diciembre', 'hora' => '11:30'],
        ['cliente' => 'Aaron Luna', 'fecha' => '30 de diciembre', 'hora' => '13:00'],
    ];

    return view('citas', ['citas' => $citas]);
});
