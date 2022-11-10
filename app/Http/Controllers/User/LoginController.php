<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function index()
    {
        //dd();
        return view('login.index');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->only(['user_id', 'password']);

        if(Auth::guard('users')->attempt($credentials)){
            $user = User::where('user_id', $credentials['user_id'])->firstOrFail();
            return redirect()->route('index', ['bankCode' => $user->bank_code ] )->with([
                'message' => 'ログインしました'
            ]);
        }
        
        return back()
        ->withInput()
                ->withErrors([
                    'login' => 'ユーザーIDまたはパスワードが正しくありません'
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