<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Auth;
class Customer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    //handle customer middlware
    public function handle(Request $request, Closure $next): Response
    {
        if(!Auth::guard('customer')->check()){
            return redirect()->route('customer_login_form')->with('error','Please login first!');
        }
        
        return $next($request);
    }
}
