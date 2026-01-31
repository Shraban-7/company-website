<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'=> 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name'=> 'Sabbir Ahmed',
            'title'=> 'CEO, ' . env("APP_NAME"),
            'email' => 'sabbir@gmail.com',
            'password' => Hash::make('12345678'),
        ]);
    }
}
