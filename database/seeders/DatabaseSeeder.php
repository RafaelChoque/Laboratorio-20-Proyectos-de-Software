<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Rafael',
            'apellido_paterno' => 'Choque',
            'apellido_materno' => 'Pacajes',
            'ci' => '12345678',
            'email' => 'rafael',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
    }
}
