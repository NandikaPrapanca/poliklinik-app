<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'nullable|string',
            'id_pasien' => 'required|exists:users,id',
        ], [
            'id_poli.required' => 'Poli wajib dipilih.',
            'id_poli.exists' => 'Poli yang dipilih tidak valid.',
            'id_jadwal.required' => 'Jadwal periksa wajib dipilih.',
            'id_jadwal.exists' => 'Jadwal periksa yang dipilih tidak valid.',
            'id_pasien.required' => 'Data pasien tidak valid.',
            'id_pasien.exists' => 'Data pasien tidak ditemukan.',
        ]);

        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $request->id_jadwal)->count();

        DaftarPoli::create([
            'id_pasien' => $request->id_pasien,
            'id_jadwal' => $request->id_jadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Berhasil mendaftar ke poli.');
    }

    public function riwayat()
    {
        $riwayatPoli = DaftarPoli::with(['jadwalPeriksa.dokter.poli', 'periksas'])
            ->where('id_pasien', Auth::id())
            ->latest()
            ->get();

        return view('pasien.riwayat', compact('riwayatPoli'));
    }

    public function detailRiwayat($id)
    {
        $daftarPoli = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas.detailPeriksas.obat',
        ])
            ->where('id', $id)
            ->where('id_pasien', Auth::id())
            ->firstOrFail();

        if ($daftarPoli->periksas->isEmpty()) {
            return redirect()
                ->route('pasien.riwayat')
                ->with('error', 'Data pendaftaran poli belum diperiksa.');
        }

        $periksa = $daftarPoli->periksas->first();

        return view('pasien.detail-riwayat', compact('daftarPoli', 'periksa'));
    }
}