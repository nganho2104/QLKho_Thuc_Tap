<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['Email' => 'admin1@gmail.com'],
            [
                'Name' => 'Admin',
                'Password' => Hash::make('123456'),
                'Dia_Chi' => '123 Example Street',
                'Gioi_Tinh' => 'Nam',
                'SDT' => '0123456789',
                'Role' => 'Admin',
            ]
        );
    }
}
