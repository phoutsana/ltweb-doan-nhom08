<?php
namespace App\Http\Controllers;

use App\Models\NguoiDung;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class TaiKhoanController extends Controller
{
    public function loginForm() { return Auth::check() ? redirect()->route('tai-khoan') : view('dang-nhap'); }
    public function registerForm() { return Auth::check() ? redirect()->route('tai-khoan') : view('dang-ky'); }

    public function login(Request $request)
    {
        if (Auth::check()) return redirect()->route('tai-khoan');
        $data = $request->validate(['email' => 'required|email|max:100', 'password' => 'required|string|max:72']);
        $email = mb_strtolower(trim($data['email']));
        $ipKey = 'ltw04-login-ip:'.hash('sha256', (string) $request->ip());
        $key = 'ltw04-login:'.hash('sha256', $email.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5) || RateLimiter::tooManyAttempts($ipKey, 25)) {
            Log::warning('LTW04_LOGIN_RATE_LIMITED', ['ip' => $request->ip()]);
            return response()->view('dang-nhap', ['loiDangNhap' => 'Quá nhiều lần đăng nhập sai. Vui lòng thử lại sau.'], 429);
        }
        if (strlen($data['password']) > 72 || !Auth::attempt(['email' => $email, 'password' => $data['password'], 'trang_thai' => 'hoat_dong'])) {
            RateLimiter::hit($key, 900); RateLimiter::hit($ipKey, 900);
            Log::warning('LTW04_LOGIN_FAILED', ['ip' => $request->ip()]);
            return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng, hoặc tài khoản bị khóa.'])->withInput($request->only('email'));
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        if (Auth::user()->vai_tro === 'khach_hang') return redirect()->intended(route('tai-khoan'));
        $request->session()->forget('url.intended');
        return redirect()->route('tai-khoan');
    }

    private function checkPasswordLength(string $password): void
    {
        if (strlen($password) > 72) throw ValidationException::withMessages(['password' => 'Mật khẩu không được vượt quá 72 byte.']);
    }

    public function register(Request $request)
    {
        abort_if(Auth::check(), 403);
        if (is_string($request->input('email'))) $request->merge(['email' => mb_strtolower(trim($request->input('email')))]);
        $data = $request->validate(['ho_ten' => 'required|string|max:100', 'email' => 'required|email|max:100|unique:nguoi_dung,email', 'password' => 'required|string|min:7|max:72|confirmed']);
        $this->checkPasswordLength($data['password']);
        try {
            NguoiDung::create(['ho_ten' => $data['ho_ten'], 'email' => $data['email'], 'mat_khau' => Hash::make($data['password']), 'vai_tro' => 'khach_hang', 'trang_thai' => 'hoat_dong']);
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) return back()->withErrors(['email' => 'Email đã được đăng ký.'])->withInput($request->only('email', 'ho_ten'));
            throw $e;
        }
        return redirect()->route('login')->with('thanh_cong', 'Đăng ký thành công. Vui lòng đăng nhập.');
    }

    public function account(Request $request) { return view('tai-khoan', ['nguoiDung' => $request->user()]); }
    public function changePassword(Request $request)
    {
        $data = $request->validate(['current_password' => 'required|string|max:72', 'password' => 'required|string|min:7|max:72|confirmed|different:current_password']);
        $this->checkPasswordLength($data['password']);
        if (strlen($data['current_password']) > 72 || !Hash::check($data['current_password'], $request->user()->mat_khau)) return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        $request->user()->forceFill(['mat_khau' => Hash::make($data['password'])])->save();
        $request->session()->regenerate();
        return redirect()->route('tai-khoan')->with('thanh_cong', 'Đổi mật khẩu thành công.');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate(); $request->session()->regenerateToken();
        return redirect()->route('trang-chu')->with('thanh_cong', 'Đã đăng xuất.');
    }
}
