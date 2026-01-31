<?php

namespace Database\Seeders;

use App\Models\CompletionCount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompletionCountSeeder extends Seeder
{
    public function run()
    {
        $counters = [
            ['title' => 'Projects', 'count' => 100, 'icon' => 'icons/cubes.png'],
            ['title' => 'Products', 'count' => 20, 'icon' => 'icons/board.png'],
            ['title' => 'Clients', 'count' => 100, 'icon' => 'icons/clients.png'],
            ['title' => 'Experience', 'count' => 5, 'icon' => 'icons/03.png'],
            ['title' => 'Services', 'count' => 10, 'icon' => 'icons/service-4.png'],
        ];

        foreach($counters as $counter) {
            CompletionCount::create($counter);
        }
    }
}
