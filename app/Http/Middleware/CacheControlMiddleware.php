<?php

namespace App\Http\Middleware;

use Closure;

class CacheControlMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if($request->exists('cache')){ //cache param exists in query string
            $response->header('Cache-Control','private, max-age=604800, immutable');
        }

        return $response;
    }
}