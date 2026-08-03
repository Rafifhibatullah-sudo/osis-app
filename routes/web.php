<?php

use App\Http\Controllers\Back\EventController;
use App\Http\Controllers\Back\MemberController;
use App\Http\Controllers\Back\ScheduleController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('landing');

Route::get('/sekbit/{slug}', [FrontendController::class, 'showSekbitManual'])->name('sekbit.show');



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
