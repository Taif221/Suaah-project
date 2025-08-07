<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
 
        // 🔹 إنشاء مستخدم عادي
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // يمكنك تغييرها
            'is_admin' => false,
        ]);

        // 🔹 إنشاء مستخدم مدير
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'), // كلمة مرور واضحة
            'is_admin' => true,
        ]);

        // 🔹 تنفيذ Seeder الرحلات
        $this->call([
            TripSeeder::class,
        ]);
    }
}
