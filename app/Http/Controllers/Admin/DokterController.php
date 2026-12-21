<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DokterExport;
use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = User::where('role', 'dokter')->with('poli')->get();
        return view('admin.dokter.index', compact('dokters'));
    }

    public function create()
    {
        $polis = Poli::all();
        return view('admin.dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp',
            'no_hp' => 'required|string|max:15',
            'id_poli' => 'required|string|exists:poli,id',
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'nama.required' => 'Nama dokter wajib diisi.',
            'nama.max' => 'Nama dokter maksimal 255 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_ktp.required' => 'No. KTP wajib diisi.',
            'no_ktp.max' => 'No. KTP maksimal 16 karakter.',
            'no_ktp.unique' => 'No. KTP sudah terdaftar.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.max' => 'No. HP maksimal 15 karakter.',
            'id_poli.required' => 'Poli wajib dipilih.',
            'id_poli.exists' => 'Poli yang dipilih tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'id_poli' => $request->id_poli,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'dokter',
        ]);

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(User $dokter)
    {
        $polis = Poli::all();
        return view('admin.dokter.edit', compact('dokter', 'polis'));
    }

    public function update(Request $request, User $dokter)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp,' . $dokter->id,
            'no_hp' => 'required|string|max:15',
            'id_poli' => 'required|string|exists:poli,id',
            'email' => 'required|string|unique:users,email,' . $dokter->id,
            'password' => 'nullable|string|min:6',
        ], [
            'nama.required' => 'Nama dokter wajib diisi.',
            'nama.max' => 'Nama dokter maksimal 255 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_ktp.required' => 'No. KTP wajib diisi.',
            'no_ktp.max' => 'No. KTP maksimal 16 karakter.',
            'no_ktp.unique' => 'No. KTP sudah terdaftar.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.max' => 'No. HP maksimal 15 karakter.',
            'id_poli.required' => 'Poli wajib dipilih.',
            'id_poli.exists' => 'Poli yang dipilih tidak valid.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $updateData = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'id_poli' => $request->id_poli,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $dokter->password = Hash::make($request->password);
        }

        $dokter->update($updateData);

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(User $dokter)
    {
        try {
            $dokter->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000' || ($e->errorInfo[1] ?? null) === 1451) {
                return redirect()->back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data lain.');
            }

            throw $e;
        }

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new DokterExport, 'data-dokter.xlsx');
    }

    public function exportPdf()
    {
        $dokters = User::where('role', 'dokter')->with('poli')->get();
        $pdf = Pdf::loadView('admin.dokter.pdf', compact('dokters'));

        return $pdf->download('data-dokter.pdf');
    }
}