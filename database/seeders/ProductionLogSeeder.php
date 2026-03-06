<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductionLog;
use Carbon\Carbon;

class ProductionLogSeeder extends Seeder
{
    public function run()
    {
        $start = Carbon::create(2025, 1, 1, 8, 0, 0); // mulai jam kerja pabrik

        for ($i = 0; $i < 700; $i++) {

            $date = $start->copy()->addMinutes($i * 10); // setiap data beda 10 menit

            $totalWide = rand(7000, 10000);

            ProductionLog::create([
                'production_date' => $date->toDateString(),
                'month' => $date->format('F'),
                'day_in_a_week' => $date->dayOfWeekIso,
                'n_fabric' => rand(1, 10),
                'total_wide' => $totalWide,
            ]);
        }
    }
}
