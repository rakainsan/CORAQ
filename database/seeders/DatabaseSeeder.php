<?php

namespace Database\Seeders;

use App\Models\Sensor;
use App\Models\SensorParameter;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // $this->call(SensorSeeder::class);
        // Buat user admin
        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);


        // Buat sensor
        $sensors = [
            ['nama' => 'Sensor pH', 'type' => 'pH'],
            ['nama' => 'Sensor Turbidity', 'type' => 'turbidity'],
            ['nama' => 'Sensor Temperature', 'type' => 'temperature']
        ];

        foreach ($sensors as $sensor) {
            $s = Sensor::create([
                'user_id' => $admin->id,
                'nama' => $sensor['nama'],
                'type' => $sensor['type']
            ]);

            // Buat parameter untuk setiap sensor
            $parameterNama = ucfirst($sensor['type']);
            $unit = $sensor['type'] == 'pH' ? 'pH' : ($sensor['type'] == 'turbidity' ? 'NTU' : '°C');

            SensorParameter::create([
                'sensor_id' => $s->id,
                'parameter_nama' => $parameterNama,
                'unit' => $unit
            ]);
            $this->call([
                SensorLogsSeeder::class,
                ProductionLogSeeder::class,
            ]);
        }
    }
}
