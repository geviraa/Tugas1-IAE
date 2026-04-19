<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $response = Http::get('https://catfact.ninja/fact');

    $data = $response->json();

    return view('catfact', ['fact' => $data['fact']]);
});
