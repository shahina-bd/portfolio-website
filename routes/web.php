<?php

use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/skills', [HomeController::class, 'skills']);
Route::get('/portfolio', [HomeController::class, 'portfolio']);
Route::get('/contact', [HomeController::class, 'contact'])->name('contact.page');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

Route::prefix('admin')->name('admin.')->group(function () {
  Route::resource('skills', SkillController::class);
  Route::resource('portfolios', PortfolioController::class);
  Route::resource('contacts', ContactController::class);
  Route::resource('contacts', ContactController::class)->except(['create', 'store']);
});
