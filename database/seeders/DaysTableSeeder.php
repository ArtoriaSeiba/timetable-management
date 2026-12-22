<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Day;

class DaysTableSeeder extends Seeder
{
    public function run(): void
    {
        $days = [
            ['day_name' => 'Monday'],
            ['day_name' => 'Tuesday'],
            ['day_name' => 'Wednesday'],
            ['day_name' => 'Thursday'],
            ['day_name' => 'Friday'],
        ];

        foreach ($days as $day) {
            Day::updateOrCreate($day, $day);
        }
    }
}

