<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockSearchIndexing
{
    /**
     * Mark every response as not indexable unless indexing is explicitly allowed.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! config('seo.allow_indexing')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
        }

        return $response;
    }
}
