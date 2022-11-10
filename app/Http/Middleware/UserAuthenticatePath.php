<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAuthenticatePath
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $authenticated_user_bank_code = Auth::guard('users')->user()->bank_code;
        $bank_code = $request->input('bankCode');

        if( $authenticated_user_bank_code !== $bank_code){
            //dd($authenticated_user_bank_code);
            return redirect()->route('index', [ 'bankCode' => $authenticated_user_bank_code ]);
        }
        return $next($request);
    }
}
