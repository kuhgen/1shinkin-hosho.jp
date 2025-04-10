<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;

class Firewall
{
    private const IP = [
        '127.0.0.1',//ローカル
        '116.64.40.197', //Peace sumi（2024.08.20）
        '18.178.66.166', //DI Tech
        '118.238.221.154',//ガーデンプレイス恵比寿5階
        '210.170.180.31',//ガーデンプレイス恵比寿4階
        '118.238.221.183',//第21荒井ビル
        '52.155.115.9',//基金
        '52.156.40.116',//基金
    ];
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next){
        if( !$this->isAllowedIp($request->ip()) ){
            abort(403);
            //abort(403, sprintf('Acccess denied from %s', $request->ip()) );
        }
        return $next($request);
    }

    /**
     * @param string $ip
     * @return bool
     */
    private function isAllowedIp(string $ip): bool{
        return IpUtils::checkIp($ip, self::IP );
    }
}
