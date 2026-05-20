<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tavolatoveneto.com'],
            [
                'name' => 'Admin',
                'password' => 'Test1234',
                'is_admin' => true,
            ],
        );
    }
}
