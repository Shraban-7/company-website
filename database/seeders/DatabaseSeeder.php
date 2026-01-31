<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            CompletionCountSeeder::class,
            UserSeeder::class,
            RolePermissionSeeder::class,
            SettingSeeder::class,
            ServiceSeeder::class,
            ProductSeeder::class,
            JobSeeder::class,
            AddressSeeder::class,
            BlogSeeder::class,
            ProjectSeeder::class,
        ]);
    }
}
