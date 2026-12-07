<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['name' => 'admin'],
            [
                'email'    => 'admin@percetakan.com',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
