<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $services = [
            [
                'title' => 'Custom Software Development Service',
                'banner' => 'services/web.jpg',
                'icon' => 'icons/04.png',
                'description' => 'We develop high quality software for your business',
                'short_description' => 'We develop high quality software for your business',
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
