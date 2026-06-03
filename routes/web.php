<?php

use App\Http\Controllers\FactureController;
use App\Http\Controllers\FournissourController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::resource('/factures', FactureController::class);
Route::resource('/fournisseur', FournissourController::class);
