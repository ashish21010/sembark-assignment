<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Agar SuperAdmin pehle se nahi hai
        if (!User::where('email', 'super@sembark.com')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'super@sembark.com',
                'password' => Hash::make('password'),
                'role' => 1, // 1 = SuperAdmin
                'company_id' => null,
            ]);
        }
    }
}