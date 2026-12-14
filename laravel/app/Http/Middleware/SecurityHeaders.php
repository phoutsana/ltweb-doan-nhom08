<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response=$next($request);
        // Retain original weather widget and YouTube embeds, and allow pinned Chart.js CDN.
        $response->headers->set('Content-Security-Policy', "default-src 'self'; script-src 'self' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; connect-src 'self' https://api.open-meteo.com; frame-src https://www.youtube.com; object-src 'none'; base-uri 'self'; form-action 'self' https://sandbox.vnpayment.vn https://sandbox.vnpaytest.vn; frame-ancestors 'none'");
        $response->headers->set('X-Content-Type-Options','nosniff');
        $response->headers->set('X-Frame-Options','DENY');
        $response->headers->set('Referrer-Policy','strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy','camera=(), microphone=(), geolocation=()');
        if ($request->isSecure() && app()->environment('production')) $response->headers->set('Strict-Transport-Security','max-age=31536000');
        if ($request->user() || $request->is('vnpay-*','quan-tri*','dang-nhap','dang-ky','gio-hang*','dat-hang*','tai-khoan*','don-hang*','thanh-toan*')) $response->headers->set('Cache-Control','no-store, private');
        return $response;
    }
}
