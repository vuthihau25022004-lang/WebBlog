<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    // Hiển thị trang đổi mật khẩu
    public function editPassword()
    {
        return view('account.change-password');
    }

    // Xử lý đổi mật khẩu
    public function updatePassword(Request $request)
    {
        // Kiểm tra dữ liệu nhập vào
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8),
            ],
        ], [
            'current_password.required' =>
                'Vui lòng nhập mật khẩu hiện tại.',

            'current_password.current_password' =>
                'Mật khẩu hiện tại không chính xác.',

            'password.required' =>
                'Vui lòng nhập mật khẩu mới.',

            'password.confirmed' =>
                'Xác nhận mật khẩu mới không khớp.',

            'password.different' =>
                'Mật khẩu mới phải khác mật khẩu hiện tại.',

            'password.min' =>
                'Mật khẩu mới phải có ít nhất 8 ký tự.',
        ]);

        // Lấy tài khoản đang đăng nhập
        $user = Auth::user();

        // Mã hóa và cập nhật mật khẩu mới
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('account.password.edit')
            ->with('success', 'Đổi mật khẩu thành công!');
    }
}
