<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login.index');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->only(['user_id', 'password']);
        
        if(Auth::guard('users')->attempt($credentials)){
            return redirect()->route('index', ['user_id' => $credentials['user_id']] )->with([
                'message' => 'ログインしました'
            ]);
        }
    
        return back()
        ->withInput()
                ->withErrors([
                    'login' => 'ログインに失敗しました'
                ]);
        }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with([
            'message' => 'ログアウトしました'
        ]);
    }
}