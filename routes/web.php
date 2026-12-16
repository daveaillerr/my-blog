<?php

use App\Http\Controllers\RouteControl;
use App\Http\Controllers\UserBlogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/users');
});

Route::get('/users', [UserBlogController::class, 'showCount']);
Route::post('/users', [UserBlogController::class, 'addUser']);
Route::get('/users/create', [RouteControl::class, 'GoToCreateUser']);
Route::get('/users/{id}/edit', [RouteControl::class, 'GoToEditUser']);
Route::put('/users/{id}', [UserBlogController::class, 'updateUser']);
Route::patch('/users/{id}', [UserBlogController::class, 'updateUser']);
Route::delete('/users/{id}', [UserBlogController::class, 'deleteUser']);

Route::get('/blogs/create', [RouteControl::class, 'GoToCreate']);
Route::get('/blogs', [RouteControl::class, 'GoToBlog']);
Route::post('/blogs', [UserBlogController::class, 'createBlog']);
Route::get('/blogs/{id}', [RouteControl::class, 'GoToShow']);
Route::get('/blogs/{id}/edit', [RouteControl::class, 'GoToEditBlog']);
Route::put('/blogs/{id}', [UserBlogController::class, 'updateBlog']);
Route::patch('/blogs/{id}', [UserBlogController::class, 'updateBlog']);
Route::delete('/blogs/{id}', [UserBlogController::class, 'deleteBlog']);

Route::post('/blogs/{id}/comments', [UserBlogController::class, 'addComment']);
Route::delete('/comments/{id}', [UserBlogController::class, 'deleteComment']);

Route::get('/trash', [RouteControl::class, 'GoToTrash']);
Route::patch('/trash/users/{id}/restore', [UserBlogController::class, 'restoreUser']);
Route::delete('/trash/users/{id}', [UserBlogController::class, 'forceDestroyUser']);
Route::patch('/trash/blogs/{id}/restore', [UserBlogController::class, 'restoreBlog']);
Route::delete('/trash/blogs/{id}', [UserBlogController::class, 'forceDestroyBlog']);
