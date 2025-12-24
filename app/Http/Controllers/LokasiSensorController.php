<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LokasiSensor;

class LokasiSensorController extends Controller
{
    public function index()
    {
        $lokasis = LokasiSensor::latest()->get();
        return view('lokasi.index', compact('lokasis'));
    }

    public function store(Request $request)
    {
        LokasiSensor::create([
            'nama_lokasi' => $request->nama_lokasi,
            'kecamatan' => $request->kecamatan,
            'deskripsi' => $request->deskripsi,
        ]);
        return response()->json(['success' => 'Lokasi berhasil ditambahkan']);
    }

    public function edit($id)
    {
        $lokasi = LokasiSensor::find($id);
        return response()->json($lokasi);
    }

    public function update(Request $request, $id)
    {
        $lokasi = LokasiSensor::find($id);
        $lokasi->update([
            'nama_lokasi' => $request->nama_lokasi,
            'kecamatan' => $request->kecamatan,
            'deskripsi' => $request->deskripsi,
        ]);
        return response()->json(['success' => 'Lokasi berhasil diupdate']);
    }

    public function destroy($id)
    {
        LokasiSensor::find($id)->delete();
        return response()->json(['success' => 'Lokasi berhasil dihapus']);
    }
}