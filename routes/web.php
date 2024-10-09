<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommissionerController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\Controller;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('dashboard');
});

Route::group(['prefix' => 'commissioner'], function () {
    Route::get('/index', [CommissionerController::class, 'index'])->name('commissioner.index');
    Route::get('/edit/{id}', [CommissionerController::class, 'edit'])->name('commissioner.edit');
    Route::get('/create', [CommissionerController::class, 'create'])->name('commissioner.create');
    Route::get('/show/{id}', [CommissionerController::class, 'show'])->name('commissioner.show');

});

Route::group(['prefix' => 'officer'], function () {
    Route::get('/index', [OfficerController::class, 'index'])->name('officer.index');
    Route::get('/edit/{id}', [OfficerController::class, 'edit'])->name('officer.edit');
    Route::get('/create', [OfficerController::class, 'create'])->name('officer.create');
    
});



