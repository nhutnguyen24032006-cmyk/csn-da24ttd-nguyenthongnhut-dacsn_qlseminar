<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controller quản lý xác thực và hồ sơ tài khoản cá nhân:
 * - Đăng nhập, đăng ký, đăng xuất
 * - Quên mật khẩu & đặt lại mật khẩu qua email
 * - Xem/cập nhật thông tin cá nhân và đổi mật khẩu
 */
class AuthController extends Controller
{
    /**
     * Hiển thị màn hình đăng nhập.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Hiển thị màn hình đăng ký tài khoản sinh viên mới.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Xử lý đăng nhập hệ thống (kiểm tra khóa tài khoản trước khi xác thực).
     */
    public function login(Request $request): RedirectResponse
    {
        // Kiểm tra định dạng email và mật khẩu bắt buộc
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Tìm tài khoản theo email để kiểm tra trạng thái hoạt động
        $user = User::where('email', $cred['email'])->first();
        if ($user && ! $user->is_active) {
            // Từ chối nếu tài khoản đã bị Quản trị viên khóa
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tài khoản của bạn đã bị khóa bởi quản trị viên.']);
        }

        // Thử đăng nhập bằng Auth::attempt (có hỗ trợ "Ghi nhớ đăng nhập")
        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email hoặc mật khẩu chưa đúng.']);
        }

        // Làm mới session ID để chống tấn công Session Fixation
        $request->session()->regenerate();

        // Chuyển hướng về trang dự định ban đầu hoặc trang chủ
        return redirect()->intended(route('home'));
    }

    /**
     * Xử lý tạo tài khoản mới và tự động đăng nhập ngay.
     */
    public function register(Request $request): RedirectResponse
    {
        // Validate dữ liệu đầu vào và kiểm tra trùng email trong bảng users
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'student_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:15',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Mã hóa mật khẩu bằng Bcrypt trước khi lưu vào CSDL
        $data['password'] = Hash::make($data['password']);

        // Tạo bản ghi User và đăng nhập ngay vào phiên hiện tại
        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->route('home')->with('ok', 'Đăng ký tài khoản thành công.');
    }

    /**
     * Đăng xuất tài khoản và hủy phiên làm việc hiện tại.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        // Xóa sạch dữ liệu session cũ và tạo CSRF token mới
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Hiển thị màn hình yêu cầu gửi email khôi phục mật khẩu.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Gửi liên kết đặt lại mật khẩu tới email đã đăng ký.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        // Kiểm tra email hợp lệ với thông báo tiếng Việt
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không hợp lệ.',
        ]);

        // Nhờ Password Broker phát sinh token và gửi email khôi phục
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('ok', 'Đã gửi liên kết đặt lại mật khẩu vào email của bạn!')
            : back()->withInput($request->only('email'))->withErrors(['email' => 'Không tìm thấy tài khoản với email này hoặc không thể gửi liên kết.']);
    }

    /**
     * Hiển thị màn hình nhập mật khẩu mới từ đường dẫn khôi phục.
     */
    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Xác nhận token và lưu mật khẩu mới cho người dùng.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        // Xác thực token khôi phục và cập nhật mật khẩu mới kèm remember_token mới
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Phát sự kiện PasswordReset chuẩn Laravel
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('ok', 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập ngay.')
            : back()->withInput($request->only('email'))->withErrors(['email' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.']);
    }

    /**
     * Hiển thị trang cài đặt hồ sơ cá nhân của người dùng đang đăng nhập.
     */
    public function editProfile(): View
    {
        return view('profile.settings', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Cập nhật họ tên, mã số sinh viên/cán bộ và số điện thoại cá nhân.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'student_code' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:15',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
        ]);

        // Lưu thông tin mới vào hồ sơ người dùng
        $user->update($validated);

        return back()->with('ok', 'Đã cập nhật thông tin cá nhân thành công.');
    }

    /**
     * Đổi mật khẩu tài khoản sau khi kiểm tra đúng mật khẩu hiện tại.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        // Rule current_password tự động đối chiếu với mật khẩu đang lưu trong DB
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.current_password' => 'Mật khẩu hiện tại chưa chính xác.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        // Mã hóa mật khẩu mới và cập nhật
        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('ok', 'Đã đổi mật khẩu thành công.');
    }
}
