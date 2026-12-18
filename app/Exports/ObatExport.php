<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class ObatExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithColumnFormatting, WithStrictNullComparison
{
    private int $no = 0;

    public function collection(): Enumerable
    {
        return Obat::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Obat',
            'Kemasan',
            'Stok',
            'Harga',
        ];
    }

    public function map(mixed $row): array
    {
        return [
            ++$this->no,
            $row->nama_obat,
            $row->kemasan ?? '-',
            (int) $row->stok,
            (int) $row->harga,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => '#,##0',
            'E' => '"Rp "#,##0',
        ];
    }
}
