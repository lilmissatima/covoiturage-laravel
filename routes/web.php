<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrajetController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\EvaluationController;


Route::get('mes-reservations', [ReservationController::class, 'index'])->name('reservations.index');
Route::get('trajets/{trajet}/reserver', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('trajets/{trajet}/reserver', [ReservationController::class, 'store'])->name('reservations.store');


Route::post('reservations/{reservation}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');
Route::post('reservations/{reservation}/terminer', [ReservationController::class, 'terminer'])->name('reservations.terminer');

Route::get('mes-evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
Route::get('trajets/{trajet}/evaluer', [EvaluationController::class, 'create'])->name('evaluations.create');
Route::post('trajets/{trajet}/evaluer', [EvaluationController::class, 'store'])->name('evaluations.store');


Route::get('/', function () { return view('home'); })->name('home');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');


Route::resource('trajets', TrajetController::class)->only(['index','create','store']);


Route::post('trajets/{trajet}/terminer', [TrajetController::class, 'terminer'])->name('trajets.terminer');
Route::post('trajets/{trajet}/annuler', [TrajetController::class, 'annuler'])->name('trajets.annuler');
