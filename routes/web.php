<?php

use Illuminate\Support\Facades\Route;


// Rota para a página inicial (home)
Route::get('/', function () {
    return view('welcome');
});

// Rota para exibir "Hello World"
Route::get('/helloworld/',function () {
    return "Hello World";
});

// Rota para "fale conosco" com parâmetro opcional 'id'
// Se nao tiver o null ele vai dar erro dizendo que o parametro é obrigatorio, com o null ele torna o parametro opcional
Route::get('/faleconosco/{id?}',function ($id = null)
    {return "recebi o valor = $id";
});

// Rota GET para exibir a página de contato
Route::get('/contatos',function () {
    return view ('contato');
});


// rota que retornará visão contato
Route::post("/contato", ['uses'=>'App\Http\Controllers\ContatoControle@index']);
 Route::get("/contato", ['uses'=>'App\Http\Controllers\ContatoControle@index']);