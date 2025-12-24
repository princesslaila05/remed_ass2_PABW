<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\LokasiSensor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    // 1️ Menampilkan halaman & data laporan
    public function index()
    {
        // Jika admin, tampilkan semua laporan
        // Jika user, hanya tampilkan laporan miliknya
        if (Auth::user()->role == 'admin') {
            $laporans = Laporan::with(['user', 'lokasiSensor'])->latest()->get();
        } else {
            $laporans = Laporan::with('lokasiSensor')
                        ->where('user_id', Auth::id())
                        ->latest()
                        ->get();
        }

        $lokasis = LokasiSensor::all(); // Untuk dropdown
        return view('laporan.index', compact('laporans', 'lokasis'));
    }

    // 2️ Menyimpan data laporan (CREATE) + UPLOAD FILE
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|numeric',
            'deskripsi' => 'required',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Max 2MB
        ]);

        // Proses upload file jika ada
        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $filename = time() . '_' . $file->getClientOriginalName();
            $fotoPath = $file->storeAs('foto_bukti', $filename, 'public');
        }

        // Auto-hitung status risiko berdasarkan ketinggian air
        $ketinggian = $request->ketinggian_air;
        if ($ketinggian < 50) {
            $status = 'Aman';
        } elseif ($ketinggian >= 50 && $ketinggian < 100) {
            $status = 'Waspada';
        } else {
            $status = 'Bahaya';
        }

        // Simpan data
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

    // 3️ Mengambil 1 data laporan (EDIT)
    public function edit($id)
    {
        $laporan = Laporan::find($id);

        // Cek akses: user hanya bisa edit laporan miliknya
        if (Auth::user()->role != 'admin' && $laporan->user_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($laporan);
    }

    // 4️ Update data laporan (UPDATE) + UPLOAD FILE
    public function update(Request $request, $id)
    {
        $laporan = Laporan::find($id);

        // Cek akses: user hanya bisa update laporan miliknya
        if (Auth::user()->role != 'admin' && $laporan->user_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Validasi
        $request->validate([
            'lokasi_sensor_id' => 'required|exists:lokasi_sensors,id',
            'ketinggian_air' => 'required|numeric',
            'deskripsi' => 'required',
            'foto_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Proses upload file baru (jika ada)
        $fotoPath = $laporan->foto_bukti; // Gunakan foto lama sebagai default
        if ($request->hasFile('foto_bukti')) {
            // Hapus foto lama jika ada
            if ($laporan->foto_bukti && Storage::disk('public')->exists($laporan->foto_bukti)) {
                Storage::disk('public')->delete($laporan->foto_bukti);
            }

            // Upload foto baru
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

        // Update data
        $laporan->update([
            'lokasi_sensor_id' => $request->lokasi_sensor_id,
            'ketinggian_air' => $request->ketinggian_air,
            'status_risiko' => $status,
            'deskripsi' => $request->deskripsi,
            'foto_bukti' => $fotoPath,
        ]);

        return response()->json(['success' => 'Laporan berhasil diupdate']);
    }

    // 5️ Hapus data laporan (DELETE) + HAPUS FILE
    public function destroy($id)
    {
        $laporan = Laporan::find($id);

        // Cek akses: user hanya bisa hapus laporan miliknya
        if (Auth::user()->role != 'admin' && $laporan->user_id != Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Hapus file foto jika ada
        if ($laporan->foto_bukti && Storage::disk('public')->exists($laporan->foto_bukti)) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        // Hapus data dari database
        $laporan->delete();

        return response()->json(['success' => 'Laporan berhasil dihapus']);
    }
}