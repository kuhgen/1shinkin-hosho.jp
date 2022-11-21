<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {  
        //ログイン状態の場合は管理画面トップにリダイレクトする
        if(Auth::guard('administrators')->check()){
            return redirect()->route('admin');
        }
        return view('admin.login.index');
    }

    public function login(Request $request){

        $credentials = $request->only(['user_id', 'password']);

        //認証に成功した場合
        if( Auth::guard('administrators')->attempt($credentials) ){
            return redirect()->route('admin')->with([
                //'message' => 'ログインしました',
            ]);
        }

        return back()
            ->withInput()
            ->withErrors([
                'login' => 'ログイン出来ませんでした',
            ]);

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with([
            'message'=> 'ログアウトしました'
        ]);

    }
}
