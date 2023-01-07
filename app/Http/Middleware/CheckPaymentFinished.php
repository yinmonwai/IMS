<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CheckPaymentFinished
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
        // $url = trim($_SERVER['REQUEST_URI'], '/myino/');
        $url = str_replace('/myino/', '', $_SERVER['REQUEST_URI']);
        // $arr = explode('/', $_SERVER['REQUEST_URI']);
        // $url = $arr[2];
        // dd($url);
        Session::put('request_uri', $url);
        // dd(Session::get('request_uri'));
        if (! session('data')) {
            return redirect('payment');
        }

        return $next($request);
    }
}
