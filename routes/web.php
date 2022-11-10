<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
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
    
    Route::group(['prefix' => '{user_id}'], function(){
        
        Route::middleware('auth.user.path')->get('/', [User\IndexController::class, 'index'])->name('index');
        Route::middleware('auth.user.path')->get('/simulation', function($user_id){ return view('simulation.index', ['user_id' => $user_id]); })->name('simulation.index');
        Route::middleware('auth.user.path')->get('/digitalbook/faq', function($user_id){ return view('digitalbook.faq', ['user_id' => $user_id]); })->name('digitalbook.faq');
        Route::middleware('auth.user.path')->get('/digitalbook/guideline', function($user_id){ return view('digitalbook.guideline', ['user_id' => $user_id]); })->name('digitalbook.guideline');


    });

});