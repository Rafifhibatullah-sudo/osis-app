<?php

use App\Http\Controllers\Back\EventController;
use App\Http\Controllers\Back\MemberController;
use App\Http\Controllers\Back\ScheduleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('schedule', ScheduleController::class);


Route::resource('event', EventController::class);
Route::get('event/{id}/edit', [EventController::class, 'edit']);
Route::delete('/event/{id}', [EventController::class, 'destroy']);

Route::resource('member', MemberController::class);
// Route::get('back/member/create', [MemberController::class, 'create']);
// Route::post('back/member/create', [MemberController::class, 'store']);
Route::get('member/{id}/edit', [MemberController::class, 'edit']);
Route::delete('/member/{id}', [MemberController::class, 'destroy']);


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
