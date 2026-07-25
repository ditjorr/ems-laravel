<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan Department Seeder
        $this->call([
            DepartmentSeeder::class,
        ]);

        // Buat akun administrator
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@ems.com',
            'password' => 'password',
        ]);
    }
}
