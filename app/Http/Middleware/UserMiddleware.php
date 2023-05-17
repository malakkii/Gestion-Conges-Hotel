<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
    if(Auth:: check()){
        //Cheking User ==0 and admin==1
     if(Auth::user()->role =='0') {
        return $next($request);


    }else{
return redirect('/home2')->with('message','access denied ');
    }
    }
    
    return $next($request);
}
}