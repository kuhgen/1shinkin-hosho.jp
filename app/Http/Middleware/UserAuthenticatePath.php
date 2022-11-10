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
        $authenticated_user_id = Auth::guard('users')->user()->user_id;
        $user_id = $request->route('user_id');

        if( $authenticated_user_id !== $user_id){
            return redirect()->route('index', [ 'user_id' => $authenticated_user_id ] );
        }
        return $next($request);
    }
}
