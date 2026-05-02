<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EmailController;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
route::middleware('auth')->group(function () {
    Route::get('/ticket', [TicketController::class, 'index']);
    Route::post('/ticket', [TicketController::class, 'store'])->name('ticket.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/email', [EmailController::class, 'index']);
    Route::post('/email', [EmailController::class, 'store'])->name('email.store');
});