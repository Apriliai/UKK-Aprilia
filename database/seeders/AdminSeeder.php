<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'username' => 'admin',
                'email' => 'admin@sekolah.com',
                'password' => 'password123',
            ]
        );
    }
}
