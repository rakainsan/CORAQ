<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MqttListener extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listener MQTT untuk menerima data sensor dan menyimpan ke database';

    public function handle()
    {
        $server = '85184fd1a7044c0ea7fc043276f038c5.s1.eu.hivemq.cloud';
        $port = 8883;
        $clientId = 'LaravelListener_' . uniqid();
        $username = 'admin-BE';
        $password = 'Admin321';

        $connectionSettings = (new ConnectionSettings())
            ->setUsername($username)
            ->setPassword($password)
            ->setUseTls(true)
            ->setKeepAliveInterval(60);

        try {
            $mqtt = new MqttClient($server, $port, $clientId);
            $mqtt->connect($connectionSettings, true);

            $this->info("MQTT Listener AKTIF. Menunggu pesan...");
            Log::info('MQTT Listener connected to broker.');

            $mqtt->subscribe('limbah/experimental', function ($topic, $message) {

                $this->info("DATA: $message");

                try {

                    // =============================
                    // FORMAT CSV DARI ESP
                    // dev,seq,ts,ph,t1,tr1,t2,tr2,stage,vol
                    // =============================
                    $parts = array_map('trim', explode(',', $message));

                    if (count($parts) < 10) {
                        Log::warning("Format CSV tidak valid.", ['payload' => $message]);
                        return;
                    }

                    $dev   = $parts[0];
                    $seq   = $parts[1];
                    $ts    = $parts[2];
                    $ph    = $parts[3];
                    $t1    = $parts[4];
                    $tr1   = $parts[5];
                    $t2    = $parts[6];
                    $tr2   = $parts[7];
                    $stage = $parts[8];
                    $vol   = $parts[9];

                    $timestamp = now();

                    DB::beginTransaction();

                    // ======================
                    // MAPPING SENSOR_ID
                    // ======================
                    // Berdasarkan database kamu:
                    // 1 = PH Bak 1
                    // 2 = Turbidity Bak 1
                    // 3 = Temperature Bak 1
                    // 11 = Turbidity Bak 4
                    // 12 = Temperature Bak 4

                    // ======================
                    // SIMPAN BAK 1
                    // ======================
                    $this->storeReading(1, $ph, $timestamp);     // PH Bak 1
                    $this->storeReading(2, $tr1, $timestamp);    // Turbidity Bak 1
                    $this->storeReading(3, $t1, $timestamp);     // Temperature Bak 1

                    // ======================
                    // SIMPAN BAK 4
                    // ======================
                    $this->storeReading(11, $tr2, $timestamp);   // Turbidity Bak 4
                    $this->storeReading(12, $t2, $timestamp);    // Temperature Bak 4

                    // ======================
                    // SIMPAN STATUS SYSTEM
                    // ======================
                    DB::table('status_logs')->insert([
                        'topic' => $topic,
                        'message' => json_encode([
                            'device' => $dev,
                            'sequence' => $seq,
                            'timestamp_from_esp' => $ts,
                            'stage' => $stage,
                            'volume' => $vol,
                        ]),
                        'created_at' => $timestamp,
                    ]);

                    DB::commit();

                    $this->info("Data CSV berhasil disimpan.");

                } catch (\Exception $e) {

                    DB::rollBack();

                    Log::error("Gagal simpan data CSV MQTT", [
                        'error' => $e->getMessage(),
                        'payload' => $message
                    ]);

                    $this->error("Error: " . $e->getMessage());
                }

            }, 0);

            $mqtt->loop(true);

        } catch (\Exception $e) {
            Log::error('Gagal connect ke MQTT broker.', ['error' => $e->getMessage()]);
            $this->error('Gagal connect ke broker: ' . $e->getMessage());
        }
    }

    /**
     * Simpan pembacaan sensor ke database
     */
    private function storeReading($sensorId, $value, $timestamp)
    {
        if ($value === null || $value === '') {
            return;
        }

        DB::table('sensor_readings')->insert([
            'sensor_id' => $sensorId,
            'value' => floatval($value),
            'is_anomaly' => 0,
            'created_at' => $timestamp,
        ]);
    }
}