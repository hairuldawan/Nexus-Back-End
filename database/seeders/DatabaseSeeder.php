<?php

namespace Database\Seeders;

use App\Models\User;
// Guna trait bawah ni untuk menutup model events seperti hantar email automatik semasa seeding.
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
        $this->call([
            DepartmentSeeder::class,
            RoleSeeder::class,
            CategorySeeder::class,
            UserSeeder::class,
            DocumentSeeder::class,
        ]);
    }
}
