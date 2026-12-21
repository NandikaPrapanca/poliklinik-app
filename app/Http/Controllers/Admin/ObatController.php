<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ObatExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ObatController extends Controller
{
    public function index()
    {
        $obat = Obat::all();
        return view('admin.obat.index', compact('obat'));
    }

    public function create()
    {
        return view('admin.obat.create');   
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan'   => 'nullable|string|max:35',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max'      => 'Nama obat maksimal 255 karakter.',
            'kemasan.max'        => 'Kemasan maksimal 35 karakter.',
            'harga.required'     => 'Harga wajib diisi.',
            'harga.numeric'      => 'Harga harus berupa angka.',
            'harga.min'          => 'Harga minimal 0.',
            'stok.required'      => 'Stok wajib diisi.',
            'stok.integer'       => 'Stok harus berupa bilangan bulat.',
            'stok.min'           => 'Stok minimal 0.',
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'kemasan'   => $request->kemasan,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
        ]);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan'   => 'nullable|string|max:35',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max'      => 'Nama obat maksimal 255 karakter.',
            'kemasan.max'        => 'Kemasan maksimal 35 karakter.',
            'harga.required'     => 'Harga wajib diisi.',
            'harga.numeric'      => 'Harga harus berupa angka.',
            'harga.min'          => 'Harga minimal 0.',
            'stok.required'      => 'Stok wajib diisi.',
            'stok.integer'       => 'Stok harus berupa bilangan bulat.',
            'stok.min'           => 'Stok minimal 0.',
        ]);

        $obat->update([
            'nama_obat' => $request->nama_obat,
            'kemasan'   => $request->kemasan,
            'harga'     => $request->harga,
            'stok'      => $request->stok,
        ]);

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        try {
            $obat->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000' || ($e->errorInfo[1] ?? null) === 1451) {
                return redirect()->back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data lain.');
            }

            throw $e;
        }

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function exportPdf()
    {
        $obat = Obat::all();
        $pdf = Pdf::loadView('admin.obat.pdf', compact('obat'));

        return $pdf->download('data-obat.pdf');
    }
}