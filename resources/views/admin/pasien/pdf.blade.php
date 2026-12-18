<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pasien</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h2 { text-align: center; margin-bottom: 4px; font-size: 16px; }
        p.subtitle { text-align: center; margin-top: 0; margin-bottom: 16px; font-size: 10px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-size: 10px; text-transform: uppercase; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Data Pasien</h2>
    <p class="subtitle">Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB</p>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Nama Pasien</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pasiens as $index => $pasien)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $pasien->nama }}</td>
                    <td>{{ $pasien->email }}</td>
                    <td>{{ $pasien->no_ktp ?? '-' }}</td>
                    <td>{{ $pasien->no_hp ?? '-' }}</td>
                    <td>{{ $pasien->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data pasien</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
