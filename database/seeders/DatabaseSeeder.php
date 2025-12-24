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
        // 1. Kiểm tra tổng quát: Bảng có đang trống không?
        $isTableEmpty = DB::table('admins')->count() === 0;

        // 2. Kiểm tra chi tiết: Đã có tài khoản 'admin' chưa?
        $adminMissing = ! DB::table('admins')->where('username', 'admin')->exists();

        // 3. Kết hợp logic: Thực hiện nếu bảng trống HOẶC thiếu user 'admin'
        if ($isTableEmpty || $adminMissing) {
            // Sử dụng updateOrInsert để tuyệt đối không gây lỗi Duplicate nếu có sự cố race condition
            DB::table('admins')->updateOrInsert(
                ['username' => 'admin'], // Điều kiện tìm
                [
                    'password' => Hash::make('123456'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            if ($isTableEmpty) {
                $this->command->info('Bảng trống: Đã khởi tạo dữ liệu mặc định lần đầu.');
            } else {
                $this->command->warn('Tài khoản admin bị thiếu: Đã khôi phục tài khoản admin.');
            }
        } else {
            $this->command->info('Dữ liệu đã đầy đủ. Bỏ qua seeding để bảo mật.');
        }
    }
}
