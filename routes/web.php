<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\VarieteController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\PerteController;
use App\Http\Controllers\PrixController;
use App\Http\Controllers\RecolteController;
use App\Http\Controllers\RechercheController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::middleware(['auth'])->group(function(){
    Route::get('/', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/filtre',[DashboardController::class,'filtre'])->name('dashboard.filtre');
    Route::resource('produits',ProduitController::class);
    Route::resource('varietes',VarieteController::class);
    Route::resource('ventes',VenteController::class);
    Route::resource('pertes',PerteController::class);
    Route::resource('prix',PrixController::class);
    Route::get('/produits/{id}/varietes',[ProduitController::class,'voir_varietes'])->name('liste_varietes');
    Route::resource('recoltes', RecolteController::class);
    Route::get('/recherche',[RechercheController::class,'index'])->name('recherche');
    });

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');