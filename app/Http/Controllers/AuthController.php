<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Kiểm tra input
        $admin = DB::table('admins')->where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            return response()->json([
                'status' => 'success',
                'message' => 'Đăng nhập thành công!',
                'admin' => ['id' => $admin->id, 'username' => $admin->username],
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Tài khoản hoặc mật khẩu không đúng!',
        ], 401);
    }
}
