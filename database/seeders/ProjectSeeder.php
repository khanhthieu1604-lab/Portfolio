<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('projects')->insert([
            // 1. DỰ ÁN VEDETTE: THIUU CAR RENTAL
            [
                'title' => 'Thiuu Car Rental - Hệ thống Thuê xe',
                'description' => 'Hệ thống cho thuê xe tự lái Full-stack (Laravel). Tính năng: Tìm xe, Đặt lịch, Quản lý đơn hàng và Doanh thu. Giao diện Admin chuyên nghiệp.',
                'tech_stack' => 'Laravel, SQL Server, Bootstrap',
                'github_url' => 'https://github.com/khanhthieu1604-lab/KhanhThieu-Carrental-laravel.git', // Link chuẩn
                'demo_url' => '#',
                'image_url' => 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 2. DỰ ÁN FANPAGE
            [
                'title' => 'Quản lý Fanpage "Họa" (57K Follows)',
                'description' => 'Content Writer & Manager (2021-2024). Phát triển cộng đồng 57.000 thành viên, phân tích Insight người dùng và tối ưu tương tác.',
                'tech_stack' => 'Content, Social Media',
                'github_url' => 'https://www.facebook.com/luong.thieu.161004', // Link Profile FB
                'demo_url' => 'https://www.facebook.com/luong.thieu.161004',
                'image_url' => 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=800&q=80',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 3. DỰ ÁN MOBILE
            [
                'title' => 'App Đa nền tảng (React Native)',
                'description' => 'Ứng dụng Mobile chạy trên Android/iOS kết nối API. Xử lý dữ liệu thời gian thực và giao diện chuẩn UI/UX.',
                'tech_stack' => 'React Native, MongoDB',
                'github_url' => '#',
                'demo_url' => '#',
                'image_url' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800&q=80',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // KỸ NĂNG (Giữ nguyên)
        DB::table('skills')->insert([
            ['name' => 'Kotlin / Android', 'proficiency' => 90, 'icon' => 'fab fa-android', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'React Native', 'proficiency' => 85, 'icon' => 'fab fa-react', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laravel / PHP', 'proficiency' => 80, 'icon' => 'fab fa-laravel', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SQL Server', 'proficiency' => 80, 'icon' => 'fas fa-database', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Teamwork', 'proficiency' => 95, 'icon' => 'fas fa-users', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}