<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/posts2',
    [PostController::class, 'index2']
)->name('posts.index2');

Route::get('/post/create',
[PostController::class, 'create']
);

Route::post('/post/create',
[PostController::class, 'store']
)->name('posts.store');

Route::get('/post/{post}',
[PostController::class, 'show']
)->name('post.show');

Route::get('/post/edit/{post}',
[PostController::class, 'edit']
)->name('post.edit');

Route::post('/post/update',
[PostController::class, 'update']
)->name('post.update');

Route::post('/post/delete/{post}',
[PostController::class, 'destroy']
)->name('post.delete');


Route::get('/', function () {
    return Inertia::render('Welcome');
});

// Route::get(
//     '/posts3',
//     [PostController::class, 'indexNormalSql']
// );

// Route::get(
//     '/posts/create/normalsql',
//     [PostController::class, 'createPostWithNormalSql']
// );

// Route::get(
//     '/posts/update/normalsql',
//     [PostController::class, 'updatePostWithNormalSql']
// );

// Route::get(
//     '/posts/delete/normalsql',
//     [PostController::class, 'deletePostWithNormalSql']
// );

// Route::get(
//     '/posts/create/bulk',
//     [PostController::class, 'createBulkPostWithNormalSql']
// );

// Route::get(
//     '/posts/create/querybuilder',
//     [PostController::class, 'createPostWithQueryBuilder']
// );

// Route::get(
//     '/posts/show/querybuilder',
//     [PostController::class, 'getPostWithQueryBuilder']
// );

// Route::get(
//     '/posts/update/querybuilder',
//     [PostController::class, 'updatePostWithQueryBuilder']
// );

// Route::get(
//     '/posts/delete/querybuilder',
//     [PostController::class, 'deletePostWithQueryBuilder']
// );

// Route::get(
//     '/posts/show/eloquent',
//     [PostController::class, 'getPostWithEloquent']
// );

// Route::get(
//     '/posts/show/eloquent/{id}',
//     [PostController::class, 'getPostWithEloquentById']
// );

// Route::post(
//     '/posts/create/eloquent',
//     [PostController::class, 'createPostWithEloquent']
// );

// Route::post(
//     '/posts/update/eloquent',
//     [PostController::class, 'updatePostWithEloquent']
// );

// Route::post(
//     '/posts/delete/eloquent/{id}',
//     [PostController::class, 'deletePostWithEloquent']
// );
