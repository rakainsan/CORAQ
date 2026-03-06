<?php

namespace Database\Seeders;

use App\Models\SensorParameter;
use App\Models\SensorParameterLog;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SensorLogsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $parameters = SensorParameter::all();

        foreach ($parameters as $param) {
            $baseValue = $param->type == 'pH' ? 7.0 : ($param->type == 'turbidity' ? 50 : 30);

            for ($i = 0; $i < 100; $i++) {
                $value = $this->generateRandomValue($param->type, $baseValue);

                SensorParameterLog::create([
                    'parameter_id' => $param->id,
                    'value' => $value,
                    'status' => $this->determineStatus($param->type, $value),
                    'created_at' => Carbon::now()->subMinutes($i * 10)
                ]);
            }
        }
    }

    private function generateRandomValue($type, $baseValue)
    {
        $randomFactor = rand(-10, 10) / 10;
        return $type == 'pH' ?
            max(6, min(9, $baseValue + $randomFactor)) :
            ($type == 'turbidity' ?
                max(0, min(100, $baseValue + ($randomFactor * 10))) :
                max(20, min(40, $baseValue + $randomFactor)));
    }

    private function determineStatus($type, $value)
    {
        if ($type == 'pH') {
            return $value > 8.5 ? 'warning' : ($value > 9 ? 'danger' : 'normal');
        } elseif ($type == 'turbidity') {
            return $value > 80 ? 'warning' : ($value > 90 ? 'danger' : 'normal');
        } else {
            return $value > 35 ? 'warning' : ($value > 38 ? 'danger' : 'normal');
        }
    }
}
