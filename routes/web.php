<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $posts = [];
    $posts = Auth::user()->userPosts()->latest()->get();
    // $posts = Post::where('user_id', Auth::id())->get();
    return view('home', ['posts' => $posts]);
});

Route::post('/register', [UserController::class, 'register']);

Route::post('/logout', [UserController::class, 'logout']);

Route::post('/login', [UserController::class, 'login']);


//Blog Post Routes
Route::post('/create-post', [PostController::class, 'createPost']);