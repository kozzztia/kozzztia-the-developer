<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/graphics', [PageController::class, 'graphics'])->name('graphics');
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::post('/contact', ContactController::class)->middleware('throttle:contact')->name('contact');
