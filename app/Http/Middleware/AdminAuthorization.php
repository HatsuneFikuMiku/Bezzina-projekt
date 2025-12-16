<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthorization
{
 function handle(Request $request, Closure $next): Response
    {
        if(session('admin_token') !== 'admin')
        {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
