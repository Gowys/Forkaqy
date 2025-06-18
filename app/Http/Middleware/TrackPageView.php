<?php

// app/Http/Middleware/TrackPageView.php
namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;

class TrackPageView
{
    public function handle(Request $request, Closure $next)
    {
        // Don't track admin pages
        if (strpos($request->path(), 'admin') === 0) {
            return $next($request);
        }
        
        // Create page view record
        PageView::create([
            'page_url' => $request->path(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referrer' => $request->header('referer')
        ]);
        
        return $next($request);
    }
}