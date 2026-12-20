<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MehaajAdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@mehaaj.de'],
            [
                'name' => 'Maison MEHAAJ Admin',
                'password' => Hash::make('Mehaaj@2026'),
                'role' => 'super_admin',
                'avatar' => null,
            ]
        );
    }
}
