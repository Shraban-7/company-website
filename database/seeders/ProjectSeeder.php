<?php

namespace Database\Seeders;

use App\Models\ProjectBudget;
use App\Models\ProjectStartingTime;
use App\Models\ProjectType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $this->saveTypes();
        $this->saveBudgets();
        $this->saveStartingTime();
    }

    private function saveTypes()
    {
        $types = ['New', 'Update Existing', 'Bug Fixing'];

        foreach ($types as $type) {
            ProjectType::create(['type' => $type]);
        }
    }

    private function saveBudgets()
    {
        $budgets = [
            [50000, 100000],
            [10000, 500000],
            [500000, 1000000],
            [1000000, 2000000],
        ];

        foreach ($budgets as $budget) {
            ProjectBudget::create([
                'from' => $budget[0],
                'to' => $budget[1],
            ]);
        }
    }

    private function saveStartingTime()
    {
        $times = ['2 week', '3 week', '5 week'];

        foreach ($times as $time) {
            ProjectStartingTime::create(['starting_time' => $time]);
        }
    }
}
