<?php

use App\Http\Controllers\Post\PostController;
use App\Http\Controllers\Comment\CommentController;
use Illuminate\Support\Facades\Route;

// Главная страница
Route::view('/', 'welcome')->name('home');

// Публичные маршруты (Доступны всем без авторизации)
Route::get('posts', [PostController::class, 'index'])->name('posts.index');
Route::get('posts/{post}', [PostController::class, 'show'])->name('posts.show');

// Маршруты, доступные только авторизованным пользователям
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Защищенный CRUD для постов (Явно прописываем форму создания перед другими роутами)
    // Изменили URL с 'posts/create' на 'publish-post'
    Route::get('publish-post', [PostController::class, 'create'])->name('posts.create');

    Route::post('posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Ресурсные маршруты для комментариев
    Route::resource('comments', CommentController::class);
});

require __DIR__.'/settings.php';

