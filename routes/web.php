<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

// Halaman utama
Route::get('/', [PageController::class, 'home'])->name('home');

// Halaman kursus
Route::get('/courses', [PageController::class, 'courses'])->name('courses.index');
Route::get('/courses/{slug}', [PageController::class, 'courseShow'])->name('courses.show');


// Artikel
Route::get('/articles', [PageController::class, 'articles'])->name('articles.index');
Route::get('/articles/{slug}', [PageController::class, 'articleShow'])->name('articles.show');

Route::get('/articles', [PageController::class, 'articles'])->name('articles.index');
Route::get('/articles/{id}', [PageController::class, 'articleShow'])->name('articles.show');



// Halaman lainnya
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');


// Detail kursus
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');