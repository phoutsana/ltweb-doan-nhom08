<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PhanQuyen
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) return redirect()->guest(route('login'));
        if ($user->trang_thai !== 'hoat_dong') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['email' => 'Tài khoản đã bị khóa.']);
        }
        abort_unless(in_array($user->vai_tro, $roles, true), 403);
        return $next($request);
    }
}
