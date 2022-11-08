<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

//管理者
Route::prefix('admin')->group(function(){
    
    Route::get('/login', [Admin\LoginController::class, 'index']);
    Route::post('/login', [Admin\LoginController::class, 'login'])->name('admin.login');

});

Route::prefix('admin')->middleware('auth:administrators')->group(function(){

    Route::get('/', [Admin\IndexController::class, 'index'])->name('admin');
    Route::get('/users', [Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [Admin\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users/store', [Admin\UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::patch('/users/{user}/update', [Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('users/{user}/delete', [Admin\UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/logout', [Admin\LoginController::class, 'logout']);

});

// ユーザー
Route::get('login', [User\LoginController::class, 'index']);
Route::post('login', [User\LoginController::class, 'login'])->name('login');
Route::get('logout', [User\LoginController::class, 'logout'])->name('logout');

// Route::get('/', [User\IndexController::class, 'index'])
//     ->middleware('auth.user:users')->name('index');

Route::middleware('auth.user:users')->group( function() {

    Route::get('/', [User\IndexController::class, 'index'])->name('index');
    
    Route::get('/simulation', function(){
        return view('simulation.index');
    })->name('simulation.index');
    Route::get('/digitalbook/faq', function(){
        return view('digitalbook.faq');
    })->name('digitalbook.faq');
    Route::get('/digitalbook/guideline', function(){
        return view('digitalbook.guideline');
    })->name('digitalbook.guideline');

});