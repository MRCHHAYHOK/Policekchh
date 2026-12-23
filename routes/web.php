<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommissionerController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\AdministrationController;
use App\Http\Controllers\LoginController;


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
})->name('home');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::group(['prefix' => 'commissioner'], function () {
    Route::get('/index', [CommissionerController::class, 'index'])->name('commissioner.index');
    Route::get('/edit/{id}', [CommissionerController::class, 'edit'])->name('commissioner.edit');
    Route::get('/create', [CommissionerController::class, 'create'])->name('commissioner.create');
    Route::get('/show/{id}', [CommissionerController::class, 'show'])->name('commissioner.show');
    Route::delete('/commissioner/{id}', [CommissionerController::class, 'destroy'])->name('commissioner.destroy');
    Route::post('/commissioner-store', [CommissionerController::class, 'store'])->name('commissioner.store');



});


Route::group(['prefix' => 'officer'], function () {
    Route::get('/index', [OfficerController::class, 'index'])->name('officer.index');
    Route::get('/edit/{id?}', [OfficerController::class, 'edit'])->name('officer.edit');
    Route::get('/show/{id?}', [OfficerController::class, 'show'])->name('officer.show');
    Route::get('/create', [OfficerController::class, 'create'])->name('officer.create');
    
    
});

Route::group(['prefix' => 'administration'], function () {
    Route::get('/index', [AdministrationController::class, 'index'])->name('administration.index');
    
    
    
});



