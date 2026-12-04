<?php

namespace Database\Seeders;

use App\Models\Course;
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

        foreach (['Повышение квалификации', 'Курс переподготовки', 'Курс по охране труда'] as $name) {
            Course::Create(['name' => $name]);
        }

        User::create([
            'full_name' => "Admin",
            'login' => "Admin26",
            'password' => 'Demo20',
            "phone" => "+71231231212",
            'is_admin' => true,
            'email' => "admin@admin",
        ]);
    }
}
