<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminOnlySeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@mehaj.com'],
            [
                'name' => 'Maison MEHAAJ Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'avatar' => null,
            ]
        );
    }
}
