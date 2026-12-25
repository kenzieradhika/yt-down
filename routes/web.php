<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DownloadController;
Route::view('/', 'home');
Route::post('/download', DownloadController::class)->middleware('throttle:6,1');
