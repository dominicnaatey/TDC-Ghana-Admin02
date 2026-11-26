<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Security headers
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), midi=(), sync-xhr=(), microphone=(), camera=(), magnetometer=(), gyroscope=(), fullscreen=(self), payment=()');
        
        // HSTS (HTTP Strict Transport Security)
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }
        
        // Content Security Policy (CSP)
        // Note: This is a relatively permissive CSP to avoid breaking common integrations.
        // In a production environment, this should be tightened based on actual needs.
        $isLocal = app()->environment('local');
        $vite = $isLocal ? " http://localhost:5173 http://127.0.0.1:5173 http://[::1]:5173 ws://localhost:5173 ws://127.0.0.1:5173 ws://[::1]:5173" : "";

        $csp = "default-src 'self'; ";
        $csp .= "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://www.google.com https://www.gstatic.com https://mux.com *.mux.com https://www.googletagmanager.com https://www.google-analytics.com{$vite}; ";
        $csp .= "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://fonts.bunny.net{$vite}; ";
        $csp .= "img-src 'self' data: https: https://image.mux.com *.mux.com https://www.google-analytics.com https://stats.g.doubleclick.net; ";
        $csp .= "media-src 'self' blob: https://mux.com *.mux.com *.mux.io; ";
        $csp .= "font-src 'self' https://fonts.gstatic.com https://fonts.bunny.net; ";
        $csp .= "connect-src 'self' https: *.mux.com *.mux.io https://www.google-analytics.com https://analytics.google.com https://stats.g.doubleclick.net{$vite}; ";
        $csp .= "frame-src 'self' https://www.google.com https://recaptcha.google.com https://mux.com *.mux.com; ";
        $csp .= "worker-src 'self' blob:; ";
        $csp .= "object-src 'none';";
        
        $response->headers->set('Content-Security-Policy', $csp);

        return $response;
    }
}
