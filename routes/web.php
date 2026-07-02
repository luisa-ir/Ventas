<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');

});
Route::get('/coches-revisiones', [ConsultasController::class, 'cocheJoinRevisiones']);
    Route::get('/cliente-historial/{id}', [ConsultasController::class, 'clienteConTodo']);


    //coches-revisiones
    //cliente-historial/1
