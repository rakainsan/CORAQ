<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use App\Models\SensorParameter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SensorManagementController extends Controller
{
    // Menampilkan daftar sensor
    public function index()
    {
        $sensors = Sensor::with('parameters')->paginate(10);
        return view('admin.sensors.index', compact('sensors'));
    }

    // Menampilkan form tambah sensor
    public function create()
    {
        $sensorTypes = ['pH', 'turbidity', 'temperature', 'ketinggian'];
        $baks = ['1' => 'Bak 1', '4' => 'Bak 4']; // opsi bak
        return view('admin.sensors.create', compact('sensorTypes', 'baks'));
    }

    // Menyimpan sensor baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'type' => 'required|in:pH,turbidity,temperature,ketinggian',
            'bak'  => 'required|in:1,4', // validasi bak
            'parameters' => 'required|array|min:1',
            'parameters.*.nama' => 'required|string|max:255',
            'parameters.*.unit' => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($validated) {
            $sensor = Sensor::create([
                'nama' => $validated['nama'],
                'type' => $validated['type'],
                'bak'  => $validated['bak'], // simpan bak
                'user_id' => auth()->id()
            ]);

            foreach ($validated['parameters'] as $param) {
                $sensor->parameters()->create([
                    'parameter_nama' => $param['nama'],
                    'unit' => $param['unit']
                ]);
            }
        });

        return redirect()->route('admin.sensors.index')
            ->with('success', 'Sensor berhasil ditambahkan');
    }

    // Menampilkan form edit sensor
    public function edit(Sensor $sensor)
    {
        $sensorTypes = ['pH', 'turbidity', 'temperature', 'ketinggian'];
        $baks = ['1' => 'Bak 1', '4' => 'Bak 4'];
        return view('admin.sensors.edit', compact('sensor', 'sensorTypes', 'baks'));
    }

    // Mengupdate sensor
    public function update(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'type' => 'required|in:pH,turbidity,temperature,ketinggian',
            'bak'  => 'required|in:1,4',
        ]);

        $sensor->update($validated);

        return redirect()->route('admin.sensors.index')
            ->with('success', 'Sensor berhasil diperbarui');
    }

    // Menghapus sensor
    public function destroy(Sensor $sensor)
    {
        DB::transaction(function () use ($sensor) {
            $sensor->parameters()->delete();
            $sensor->delete();
        });

        return redirect()->route('admin.sensors.index')
            ->with('success', 'Sensor berhasil dihapus');
    }

    // Menambahkan parameter ke sensor
    public function addParameter(Request $request, Sensor $sensor)
    {
        $validated = $request->validate([
            'parameter_nama' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
        ]);

        $sensor->parameters()->create($validated);

        return back()->with('success', 'Parameter berhasil ditambahkan');
    }

    // Menghapus parameter dari sensor
    public function removeParameter(SensorParameter $parameter)
    {
        $parameter->delete();
        return back()->with('success', 'Parameter berhasil dihapus');
    }

    public function updateParameter(Request $request, SensorParameter $parameter)
    {
        $validated = $request->validate([
            'parameter_nama' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
        ]);

        $parameter->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Parameter updated successfully'
        ]);
    }
}
