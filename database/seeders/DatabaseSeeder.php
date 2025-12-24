<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Xóa dữ liệu cũ trong bảng admins để tránh trùng lặp khi chạy lại lệnh
        DB::table('admins')->truncate();

        // Tạo tài khoản Admin mặc định
        DB::table('admins')->insert([
            'username' => 'admin',
            'password' => Hash::make('123456'), // Bắt buộc phải mã hóa bằng Hash
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
