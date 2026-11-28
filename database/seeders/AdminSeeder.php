<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@kasbon.test')->first() ?? new User();

        $admin->forceFill([
            'name'     => 'Admin Kasbon',
            'email'    => 'admin@kasbon.test',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ])->save();
    }
}
