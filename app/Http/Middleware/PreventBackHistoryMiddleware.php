<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PreventBackHistoryMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response =  $next($request);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'master-only');
        $response->headers->set('X-Download-Options', 'noopen');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate, post-check=0, pre-check=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'none'");

        // NOTE: This is a same-origin, server-rendered application, so it does not
        // need CORS. The previous code reflected any Origin back AND sent
        // Access-Control-Allow-Credentials: true, which allowed credentialed
        // cross-origin requests from ANY website. Those headers are removed.

        // Set a cookie
        $response->headers->setCookie(cookie('XSRF-TOKEN', csrf_token(), 60 * 24 * 365));
        $response->headers->setCookie(cookie('XSRF-TOKEN-OLD', csrf_token(), 60 * 24 * 365));
        $response->headers->setCookie(cookie('XSRF-TOKEN-NEW', csrf_token(), 60 * 24 * 365));
        $response->headers->setCookie(cookie('XSRF-TOKEN-OLD-NEW', csrf_token(), 60 * 24 * 365));
        $response->headers->setCookie(cookie('XSRF-TOKEN-NEW-OLD', csrf_token(), 60 * 24 * 365));
        $response->headers->setCookie(cookie('XSRF-TOKEN-OLD-NEW-OLD', csrf_token(), 60 * 24 * 365));
        $response->headers->setCookie(cookie('XSRF-TOKEN-NEW-OLD-NEW', csrf_token(), 60 * 24 * 365));

        // Idle-timeout: log an authenticated admin out after 1 hour of inactivity.
        // (Previously gated on a 'logged_in' session flag that was never set, so
        // this never actually ran.)
        if (Auth::check()) {
            $lastActivity = $request->session()->get('last_activity');
            if ($lastActivity && (time() - $lastActivity > 3600)) { // 1 hour
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('admin.login')
                    ->with('message', 'Your session expired due to inactivity. Please log in again.');
            }
            $request->session()->put('last_activity', time());
        }


        // Set a CSRF token
        $response->headers->set('X-CSRF-TOKEN', csrf_token());

        // Set a CSRF token in the session
        $request->session()->put('csrf_token', csrf_token());

        // Set a CSRF token in the session for AJAX requests
        if ($request->ajax()) {
            $request->session()->put('csrf_token', csrf_token());
            $request->session()->put('csrf_token_ajax', csrf_token());
        } else {
            $request->session()->forget('csrf_token_ajax');
        }

        // Set a CSRF token in the session for form submissions
        if ($request->isMethod('post')) {
            $request->session()->put('csrf_token', csrf_token());
            $request->session()->put('csrf_token_form', csrf_token());
        } else {
            $request->session()->forget('csrf_token_form');
        }
        return $response;
    }
}
