<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer',
        ], [
            'obat_json.required' => 'Obat wajib dipilih minimal satu.',
            'biaya_periksa.required' => 'Biaya periksa wajib diisi.',
            'biaya_periksa.integer' => 'Biaya periksa harus berupa angka.',
        ]);

        $obatIds = json_decode($request->obat_json, true);
        $obatIds = is_array($obatIds) ? $obatIds : [];
        $counts = array_count_values($obatIds);
        ksort($counts);

        try {
            DB::transaction(function () use ($request, $obatIds, $counts) {
                $obats = [];

                foreach ($counts as $idObat => $qty) {
                    $obat = Obat::where('id', $idObat)->lockForUpdate()->firstOrFail();

                    if ($obat->stok < $qty) {
                        throw new \RuntimeException("Stok obat {$obat->nama_obat} tidak mencukupi (tersedia: {$obat->stok}).");
                    }

                    $obats[$idObat] = $obat;
                }

                $periksa = Periksa::create([
                    'id_daftar_poli' => $request->id_daftar_poli,
                    'tgl_periksa' => now(),
                    'catatan' => $request->catatan,
                    'biaya_periksa' => $request->biaya_periksa + 150000,
                ]);

                foreach ($obatIds as $idObat) {
                    DetailPeriksa::create([
                        'id_periksa' => $periksa->id,
                        'id_obat' => $idObat,
                    ]);
                }

                foreach ($counts as $idObat => $qty) {
                    $obats[$idObat]->decrement('stok', $qty);
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}