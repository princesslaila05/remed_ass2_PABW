<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sensor;

class SensorController extends Controller
{
    // 1️ Menampilkan halaman & data sensor
    public function index()
    {
        $sensors = Sensor::latest()->get();
        return view('sensor.index', compact('sensors'));
    }

    // 2️ Menyimpan data sensor (CREATE)
    public function store(Request $request)
    {
        Sensor::create([
            'lokasi' => $request->lokasi,
            'tinggi_air' => $request->tinggi_air,
            'curah_hujan' => $request->curah_hujan,
            'kelembapan_tanah' => $request->kelembapan_tanah,
            'status' => $request->status,
        ]);

        return response()->json(['success' => 'Data sensor berhasil ditambahkan']);
    }

    // 3️ Mengambil 1 data sensor (EDIT)
    public function edit($id)
    {
        $sensor = Sensor::find($id);
        return response()->json($sensor);
    }

    // 4️ Update data sensor (UPDATE)
    public function update(Request $request, $id)
    {
        $sensor = Sensor::find($id);
        $sensor->update([
            'lokasi' => $request->lokasi,
            'tinggi_air' => $request->tinggi_air,
            'curah_hujan' => $request->curah_hujan,
            'kelembapan_tanah' => $request->kelembapan_tanah,
            'status' => $request->status,
        ]);

        return response()->json(['success' => 'Data sensor berhasil diupdate']);
    }

    // 5️ Hapus data sensor (DELETE)
    public function destroy($id)
    {
        Sensor::find($id)->delete();
        return response()->json(['success' => 'Data sensor berhasil dihapus']);
    }
}