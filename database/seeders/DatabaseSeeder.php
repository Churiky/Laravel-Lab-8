<?php

namespace Database\Seeders;
use App\Models\Category;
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
        $this->call(StudentCourseSeeder::class);

        \App\Models\Category::factory()
            ->count(5)
            ->hasProducts(10)
            ->create();

        // Tạo 5 user, mỗi user có 1 profile
        \App\Models\User::factory(5)->create()->each(function ($user) {
            $user->profile()->create([
                'address' => fake()->address(),
                'phone' => fake()->phoneNumber(),
            ]);
        });

        // Tạo 1 user test (nếu muốn)
        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
