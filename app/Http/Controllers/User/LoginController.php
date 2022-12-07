<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function index()
    {
        //dd();
        //var_dump(Auth::guard('users')->check());
        if(Auth::guard('users')->check() ){
            $user = Auth::guard('users')->user();
            return redirect()->route('index', ['bankCode' => $user->bank_code ] );
        }

        return view('login.index');
    }
    
    public function login(Request $request)
    {   
        $credentials = $request->only(['user_id', 'password']);
        
        //$user = User::where('user_id', $credentials['user_id'])->first();
        $user = User::where(DB::raw('BINARY `user_id`'), $credentials['user_id'])->first();
        if($user && $user->password === $credentials['password']) {
            Auth::guard('users')->login($user);
            return redirect()->route('index', ['bankCode' => $user->bank_code ] )->with([
                'message' => 'ログインしました'
            ]);
        }
        // if(Auth::guard('users')->attempt($credentials)){
        //     $user = User::where('user_id', $credentials['user_id'])->firstOrFail();
        //     return redirect()->route('index', ['bankCode' => $user->bank_code ] )->with([
        //         'message' => 'ログインしました'
        //     ]);
        // }
        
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

        Session::flash('message', 'ログアウトしました');
        return view('login.logout');
        
        // return redirect()->route('login')->with([
        //     'message' => 'ログアウトしました'
        // ]);
    }
}