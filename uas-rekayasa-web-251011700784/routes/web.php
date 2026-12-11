<?php
use Illuminate\Support\Facades\Route; use App\Http\Controllers\AgendaController; use App\Http\Controllers\AuthController;
Route::get('/',[AgendaController::class,'publicIndex'])->name('home');
Route::middleware('guest')->group(function(){ Route::get('/login',[AuthController::class,'showLogin'])->name('login'); Route::post('/login',[AuthController::class,'login'])->name('login.process'); });
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function(){ Route::get('/agenda/pdf',[AgendaController::class,'pdf'])->name('agendas.pdf'); Route::resource('agendas',AgendaController::class); });
