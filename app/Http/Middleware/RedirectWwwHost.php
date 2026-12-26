<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectWwwHost
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->getHost() === 'www.fujeiraretrostore.com') {
            return redirect()->away('https://fujeiraretrostore.com'.$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
