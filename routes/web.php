<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('welcome');

// laravel/ui: login, logout (POST), register, password reset
Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('books', BooksController::class)->only(['index', 'create', 'store', 'show']);
Route::resource('authors', AuthorsController::class)->only(['index', 'create', 'store', 'show']);
Route::resource('users', UsersController::class)->only(['index', 'show']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('books', Admin\BooksController::class)->only(['index', 'show']);
    Route::resource('users', Admin\UsersController::class)->only(['index', 'show']);
    Route::resource('reviews', Admin\ReviewsController::class)->only(['edit', 'update']);
    Route::resource('marks', Admin\MarksController::class)->only(['edit', 'update']);

    Route::resource('friends', Admin\FriendsController::class)->only(['index', 'destroy']);
    Route::put('friends/{friends}/{status}', [Admin\FriendsController::class, 'update'])->name('friends.update');
    Route::get('friends/{friends}', [Admin\FriendsController::class, 'create'])->name('friends.create');
});

Route::get('bookuser/remove/{book}', [Admin\BookUserController::class, 'remove'])->name('remove');
Route::get('bookuser/add/{book}', [Admin\BookUserController::class, 'add'])->name('add');
