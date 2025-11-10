<?php

use Illuminate\Support\Facades\Route;

// Servir la aplicación Vue.js compilada
Route::get('/{any}', function () {
    return file_get_contents(public_path('index.html'));
})->where('any', '^(?!api|storage|uploads).*$');
