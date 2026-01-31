<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run()
    {
        Setting::create([
            'company_name' => 'Spinner Tech',
            'phone' => '01328212606',
            'email' => 'slashsofttech@gmail.com',
            'company_logo' => 'images/logo.png',
            'company_color' => '#1e9ad6',
            'footer_text' => 'A Professional Website Development and Software Development Company in Bangladesh',
        ]);
    }
}
