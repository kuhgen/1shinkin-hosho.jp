<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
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
Route::prefix('admin')->middleware('firewall')->group(function(){
    
    Route::get('/login', [Admin\LoginController::class, 'index']);
    Route::post('/login', [Admin\LoginController::class, 'login'])->name('admin.login');

});

Route::prefix('admin')->middleware(['firewall', 'auth:administrators'])->group(function(){

    Route::get('/', [Admin\UserController::class, 'index'])->name('admin');
    Route::get('/users', [Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [Admin\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users/store', [Admin\UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::patch('/users/{user}/update', [Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('users/{user}/delete', [Admin\UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/bank_code', [Admin\UserController::class, 'indexBankCode'])->name('admin.bank_code.index');

    Route::get('/logout', [Admin\LoginController::class, 'logout']);

});

// ユーザー
Route::get('login', [User\LoginController::class, 'index']);
Route::post('login', [User\LoginController::class, 'login'])->name('login');

// Route::get('/', [User\IndexController::class, 'index'])
//     ->middleware('auth.user:users')->name('index');

Route::middleware('auth.user:users')->group( function() {

    Route::middleware('auth.user.path')->get('/', function( Request $request ){ 
        return view('index', [ 'bank_code'=> $request->input('bankCode') ] ); 
    })->name('index');
    
    Route::middleware('auth.user.path')->get('/digitalbook/guideline', function( Request $request ){ 
        return view('digitalbook.guideline', [ 'bank_code'=> $request->input('bankCode') ]); 
    })->name('digitalbook.guideline');
    
    Route::middleware('auth.user.path')->get('/simulation', function( Request $request ){ 
        return view('simulation.index', ['bank_code' => $request->input('bankCode') ]); 
    })->name('simulation.index');
    
    Route::middleware('auth.user.path')->get('/digitalbook/faq', function( Request $request ){ 
        return view('digitalbook.faq', ['bank_code' => $request->input('bankCode') ]); 
    })->name('digitalbook.faq');
    
    Route::middleware('auth.user.path')->get('/movie', function( Request $request ){ 
        return view('movie.index', ['bank_code' => $request->input('bankCode') ]); 
    })->name('movie.index');
    
    Route::middleware('auth.user.path')->get('/chatbot', function( Request $request ){ 
        return view('chatbot.index', ['bank_code' => $request->input('bankCode') ]); 
    })->name('chatbot.index');
    

    Route::get('logout', [User\LoginController::class, 'logout'])->name('logout');
});


Route::middleware('auth.user:users')->group( function () {
    Route::get('/digitalbooks/{path?}/', function (Request $request,$path='') {
        // index.htmlなどの拡張子が必要
        
        if($path===''){
            abort(404);
        }

        $rp = resource_path('digitalbooks/' . $path );
        $ext = File::extension($rp);

        // 拡張子がない場合は404
        if($ext === ''){
            abort(404);
        }

        $headers = [];
        if(File::exists($rp)){
            if($ext === 'index.html'){
                $headers = ['Content-Type' => 'text/html'];
            }
            if($ext === 'css'){
                $headers = ['Content-Type' => 'text/css'];
            }
            if($ext === 'txt'){
                $headers = ['Content-Type' => 'text/plain'];
            }
            return response()->file($rp, $headers);
        }else{
            abort(404);
        }
            
    })->where('path', '.*');
});