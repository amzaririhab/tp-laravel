<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduitController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/bonjour', function () {
    return 'Bonjour Laravel !';
});
Route ::get('/contact', function () {
    return 'Page de contact';
});


Route::get('/produits', [ProduitController::class, 'index']);