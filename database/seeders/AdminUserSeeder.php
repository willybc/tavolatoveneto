<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'willybc06@gmail.com'],
            [
                'name' => 'Willy',
                'password' => 'Test1234',
                'is_admin' => true,
            ],
        );
    }
}
