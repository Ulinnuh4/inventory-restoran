<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Manajer Restoran',
            'email'    => 'manajer@resto.test',
            'password' => Hash::make('password'),
            'role'     => 'manajer',
        ]);

        User::create([
            'name'     => 'Kapten Dapur',
            'email'    => 'kapten@resto.test',
            'password' => Hash::make('password'),
            'role'     => 'kapten',
        ]);
    }
}