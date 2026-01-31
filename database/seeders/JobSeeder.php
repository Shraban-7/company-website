<?php

namespace Database\Seeders;

use App\Models\JobInformation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobSeeder extends Seeder
{
    public function run()
    {
        $jobs = [
            [
                'title' => 'Web Developer (Laravel)',
                'description' => 'Web developer needed for our team!',
                'short_description' => 'Web developer needed for our team!',
                'employment_status' => 'Full Time',
                'work_environment' => 'Onsite',
                'facilities' => fake()->text(200),
                'requirements' => fake()->text(500),
                'responsibilities' => fake()->text(500),
                'image' => 'jobs/web.jpg',
            ],
            [
                'title' => 'App Developer (Flutter)',
                'description' => 'App developer needed for our team!',
                'short_description' => 'App developer needed for our team!',
                'employment_status' => 'Full Time',
                'work_environment' => 'Onsite',
                'facilities' => fake()->text(200),
                'requirements' => fake()->text(500),
                'responsibilities' => fake()->text(500),
                'image' => 'jobs/app.jpeg',
            ],
        ];

        foreach ($jobs as $job) {

            $job['slug'] = str_slug($job['title']);

            JobInformation::create($job);
        }
    }
}
