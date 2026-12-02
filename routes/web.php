<?php

use App\Http\Controllers\ChamadoController;
use Illuminate\Support\Facades\Route;

// Redirecionamento da raiz para a listagem de chamados
Route::get('/', function () {
    return redirect('/chamados');
});

// TODO: Importe o ChamadoController no topo do arquivo e registre abaixo a rota de recurso (Route::resource) para 'chamados'
Route::resource('chamados', ChamadoController::class);