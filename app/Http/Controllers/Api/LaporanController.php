<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\LokasiSensor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $laporans = Laporan::with(['user', 'lokasiSensor'])->latest()->get();
        } else {
            $laporans = Laporan::with('lokasiSensor')
                        ->where('user_id', Auth::id())
                        ->latest()
                        ->get();
        }

        $lokasis = LokasiSensor::all();
        return view('laporan.index', compact('laporans', 'lokasis'));
    }

    public function store(Request $request)
    {
        // Validasi dengan format file jpg/png/pdf
        $request->validate([
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'foto_bukti.mimes' => 'File harus berformat jpg, jpeg, png, atau pdf',
            'foto_bukti.max' => 'Ukuran file maksimal 2MB',
        ]);

        // Upload file ke storage/app/public
        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $fotoPath = $file->storeAs('foto_bukti', $filename, 'public');
        }

        // Auto-hitung status risiko
        $ketinggian = $request->ketinggian_air;
        if ($ketinggian < 50) {
            $status = 'Aman';
        } elseif ($ketinggian >= 50 && $ketinggian < 100) {
            $status = 'Waspada';
        } else {
            $status = 'Bahaya';
        }

        Laporan::create([
            'user_id' => Auth::id(),
            'lokasi_sensor_id' => $request->lokasi_sensor_id,
            'ketinggian_air' => $request->ketinggian_air,
            'status_risiko' => $status,
            'deskripsi' => $request->deskripsi,
            'foto_bukti' => $fotoPath,
        ]);

        return response()->json(['success' => 'Laporan berhasil ditambahkan']);
    }

    public function edit($id)
    {
        $laporan = Laporan::find($id);

        if (Auth::user()->role != 'admin' && $laporan->user_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($laporan);
    }

    public function update(Request $request, $id)
    {
        $laporan = Laporan::find($id);

        if (Auth::user()->role != 'admin' && $laporan->user_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fotoPath = $laporan->foto_bukti;
        if ($request->hasFile('foto_bukti')) {
            // Hapus foto lama
            if ($laporan->foto_bukti && Storage::disk('public')->exists($laporan->foto_bukti)) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }

            $file = $request->file('foto_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $fotoPath = $file->storeAs('foto_bukti', $filename, 'public');
        }

        $ketinggian = $request->ketinggian_air;
        if ($ketinggian < 50) {
            $status = 'Aman';
        } elseif ($ketinggian >= 50 && $ketinggian < 100) {
            $status = 'Waspada';
        } else {
            $status = 'Bahaya';
        }

        $laporan->update([
            'lokasi_sensor_id' => $request->lokasi_sensor_id,
            'ketinggian_air' => $request->ketinggian_air,
            'status_risiko' => $status,
            'deskripsi' => $request->deskripsi,
            'foto_bukti' => $fotoPath,
        ]);

        return response()->json(['success' => 'Laporan berhasil diupdate']);
    }

    public function destroy($id)
    {
        $laporan = Laporan::find($id);

        if (Auth::user()->role != 'admin' && $laporan->user_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Hapus file foto
        if ($laporan->foto_bukti && Storage::disk('public')->exists($laporan->foto_bukti)) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        $laporan->delete();

        return response()->json(['success' => 'Laporan berhasil dihapus']);
    }
}