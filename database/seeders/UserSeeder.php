<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->delete();


        User::create([
            'name' => 'Taro',
            'email' => 'taro@email.com',
            'password' => Hash::make('password')
        ]);

        User::create([
            'name' => 'Hanako',
            'email' => 'hanako@email.com',
            'password' => Hash::make('password')
        ]);
    }
}
