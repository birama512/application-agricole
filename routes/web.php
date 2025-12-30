<?php

use App\Http\Controllers\ProduitController;
use App\Http\Controllers\VarieteController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\PerteController;
use App\Http\Controllers\PrixController;
use App\Http\Controllers\RecolteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('produits',ProduitController::class);
Route::resource('varietes',VarieteController::class);
Route::resource('ventes',VenteController::class);
Route::resource('pertes',PerteController::class);
Route::resource('prix',PrixController::class);
Route::get('/produits/{id}/varietes',[ProduitController::class,'voir_varietes'])->name('liste_varietes');
Route::resource('recoltes', RecolteController::class);