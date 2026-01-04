<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Padepokan',
            'username' => 'admin',
            'password' => Hash::make('password123'), // Passwordnya 'password123'
            'role' => 'admin',
        ]);
    }
}