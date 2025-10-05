<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AuthController;
use App\Models\Post;
use App\Models\Category;

// Головна сторінка з welcome контентом
Route::get('/', function () {
    $latestPosts = Post::published()
        ->with(['author', 'category'])
        ->latest('published_at')
        ->limit(5)
        ->get();

    $categories = Category::withCount(['posts' => function ($query) {
        $query->published();
    }])
    ->having('posts_count', '>', 0)
    ->orderBy('posts_count', 'desc')
    ->limit(10)
    ->get();

    return view('welcome', compact('latestPosts', 'categories'));
})->name('home');

// Роути автентифікації
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Профіль користувача
Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// Пости - спочатку специфічні роути, потім загальні
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});

Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::resource('categories', CategoryController::class)->only(['index','show']);
Route::resource('tags', TagController::class)->only(['index','show']);

// Коментарі тільки для авторизованих користувачів
Route::resource('posts.comments', CommentController::class)->only(['store', 'update', 'destroy'])->middleware('auth');

