<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Enumeration;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $role = Enumeration::where('code', 'ADM')->first();

        User::updateOrCreate(
            ['email' => 'admin@pkumi.ac.id'],
            [
                'name' => 'Super Admin',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'role_id' => $role?->id,
                'is_active' => true,
            ]
        );
    }
}
