<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use App\Models\Poli;

class AdminPoliController extends Controller
{
    public function index()
    {
        $polis = Poli::all();
        return view('admin.polis.index', compact('polis'));
    }

    public function create()
    {
        return view('admin.polis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_poli' => 'required',
            'keterangan' => 'nullable',
        ], [
            'nama_poli.required' => 'Nama poli wajib diisi.',
        ]);

        Poli::create($validated);
        return redirect()->route('polis.index')->with('success', 'Poli berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $poli = Poli::findOrFail($id);
        return view('admin.polis.edit', compact('poli'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_poli' => 'required',
            'keterangan' => 'nullable',
        ], [
            'nama_poli.required' => 'Nama poli wajib diisi.',
        ]);

        $poli = Poli::findOrFail($id);
        $poli->update($validated);
        return redirect()->route('polis.index')->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $poli = Poli::findOrFail($id);

        try {
            $poli->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000' || ($e->errorInfo[1] ?? null) === 1451) {
                return redirect()->back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data lain.');
            }

            throw $e;
        }

        return redirect()->route('polis.index')->with('success', 'Poli berhasil dihapus.');
    }
}
