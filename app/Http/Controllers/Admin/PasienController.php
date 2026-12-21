<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = User::where('role', 'pasien')->with('poli')->get();
        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp',
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'nama.required' => 'Nama pasien wajib diisi.',
            'nama.max' => 'Nama pasien maksimal 255 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_ktp.required' => 'No. KTP wajib diisi.',
            'no_ktp.max' => 'No. KTP maksimal 16 karakter.',
            'no_ktp.unique' => 'No. KTP sudah terdaftar.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.max' => 'No. HP maksimal 15 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
        ]);

        return redirect()->route('pasien.index')->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit(User $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_ktp' => 'required|string|max:16|unique:users,no_ktp,' . $pasien->id,
            'no_hp' => 'required|string|max:15',
            'email' => 'required|string|email|unique:users,email,' . $pasien->id,
            'password' => 'required|string|min:6',
        ], [
            'nama.required' => 'Nama pasien wajib diisi.',
            'nama.max' => 'Nama pasien maksimal 255 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_ktp.required' => 'No. KTP wajib diisi.',
            'no_ktp.max' => 'No. KTP maksimal 16 karakter.',
            'no_ktp.unique' => 'No. KTP sudah terdaftar.',
            'no_hp.required' => 'No. HP wajib diisi.',
            'no_hp.max' => 'No. HP maksimal 15 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $updateData = [
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'no_ktp' => $request->no_ktp,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $pasien->password = Hash::make($request->password);
        }

        $pasien->update($updateData);

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(User $pasien)
    {
        try {
            $pasien->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() === '23000' || ($e->errorInfo[1] ?? null) === 1451) {
                return redirect()->back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data lain.');
            }

            throw $e;
        }

        return redirect()
            ->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new PasienExport, 'data-pasien.xlsx');
    }

    public function exportPdf()
    {
        $pasiens = User::where('role', 'pasien')->get();
        $pdf = Pdf::loadView('admin.pasien.pdf', compact('pasiens'));

        return $pdf->download('data-pasien.pdf');
    }
}
