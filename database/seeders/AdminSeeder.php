<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Akun admin default untuk pengujian:
     *   email    : admin@raffathrift.com
     *   password : password123
     * Password disimpan sebagai hash (bcrypt) lewat Hash::make().
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@raffathrift.com'],
            [
                'name'     => 'Admin Raffa Thrift',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
