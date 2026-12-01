<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthApiController;
use App\Http\Controllers\PeriodApiController;
use App\Http\Controllers\DailyLogApiController;
use App\Http\Controllers\ReminderApiController;
use App\Http\Controllers\OrderApiController;
use App\Http\Controllers\ProfileApiController;
use App\Http\Controllers\ProductApiController;
use App\Http\Controllers\JournalApiController;
use App\Http\Controllers\ArticleApiController;

Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/period-records', [PeriodApiController::class, 'index']);
Route::post('/period-records', [PeriodApiController::class, 'store']);

Route::get('/daily-logs', [DailyLogApiController::class, 'index']);
Route::post('/daily-logs', [DailyLogApiController::class, 'store']);

Route::get('/reminders', [ReminderApiController::class, 'index']);
Route::post('/reminders', [ReminderApiController::class, 'store']);

Route::post('/orders', [OrderApiController::class, 'store']);
Route::get('/orders', [OrderApiController::class, 'index']);

Route::get('/profile', [ProfileApiController::class, 'index']);
Route::post('/profile', [ProfileApiController::class, 'store']);
Route::put('/profile/name', [ProfileApiController::class, 'updateName']);
Route::get('/profile/user-info', [ProfileApiController::class, 'getUserInfo']);

Route::get('/products', [ProductApiController::class, 'index']);

Route::get('/journals', [JournalApiController::class, 'index']);
Route::post('/journals', [JournalApiController::class, 'store']);
Route::delete('/journals/{id}', [JournalApiController::class, 'destroy']);

Route::get('/articles', [ArticleApiController::class, 'index']);



