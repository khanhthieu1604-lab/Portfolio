<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        $this->call(ProjectSeeder::class);
        // Thêm dữ liệu xe Demo
\Illuminate\Support\Facades\DB::table('demo_cars')->insert([
    ['name' => 'VinFast Lux A2.0', 'type' => 'Sedan', 'price' => 1200000, 'image' => 'https://storage.googleapis.com/vinfast-data-01/styles/news_360x200/public/2021_09/Lux-A2.0-mau-den_1632824339.png', 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'Mazda CX-5', 'type' => 'SUV', 'price' => 1500000, 'image' => 'https://mazdamotors.vn/media/0lhpb5ul/cx-5-new.png', 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'Honda City', 'type' => 'Sedan', 'price' => 800000, 'image' => 'https://www.honda.com.vn/images/products/cars/city/home-car.png', 'created_at' => now(), 'updated_at' => now()],
    ['name' => 'Ford Ranger', 'type' => 'Pickup', 'price' => 1000000, 'image' => 'https://www.ford.com.vn/content/dam/Ford/website-assets/ap/vn/nameplate/ranger/2021/showroom/ford-ranger-xls-at-4x2-showroom.png', 'created_at' => now(), 'updated_at' => now()],
]);
    }
    
}
