<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\CreatePost;
use App\Livewire\EditPost;
use App\Livewire\MyPosts;
use App\Livewire\ShowPost;
use App\Livewire\ShowPosts;
use App\Livewire\Dashboard;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
});


require __DIR__ . '/settings.php';

Route::get('/posts', ShowPosts::class)->name('posts');
Route::get('/posts/create', CreatePost::class)->name('posts.create');
Route::get('/posts/{post}', ShowPost::class)->name('post');
Route::get('/posts/{post}/edit', EditPost::class)->name('posts.edit');

Route::get('/my-posts', MyPosts::class)->name('my-posts');
