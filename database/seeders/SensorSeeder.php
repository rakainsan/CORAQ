<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SensorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $sensors = [
            [
                'name' => 'pH',
                'unit' => 'pH',
                'min_value' => 6,
                'max_value' => 9,
                'warning_threshold' => 8.5,
                'danger_threshold' => 9
            ],
            [
                'name' => 'Turbidity',
                'unit' => 'NTU',
                'min_value' => 0,
                'max_value' => 100,
                'warning_threshold' => 80,
                'danger_threshold' => 90
            ],
            [
                'name' => 'Temperature',
                'unit' => '°C',
                'min_value' => 20,
                'max_value' => 40,
                'warning_threshold' => 35,
                'danger_threshold' => 38
            ]
        ];

        foreach ($sensors as $sensor) {
            \App\Models\Sensor::create($sensor);
        }

        // Buat sample readings
        \App\Models\Sensor::all()->each(function ($sensor) {
            for ($i = 0; $i < 50; $i++) {
                $value = rand(
                    $sensor->min_value * 10,
                    $sensor->max_value * 10
                ) / 10;

                $sensor->readings()->create([
                    'value' => $value,
                    'status' => 'normal'
                ]);
            }
        });
    }
}
