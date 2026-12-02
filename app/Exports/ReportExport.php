<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;

class ReportExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithTitle
{
    public function __construct(private array $data)
    {
    }

    public function view(): View
    {
        return view('reports.excel', $this->data);
    }

    public function columnFormats(): array
    {
        return [
            'E' => '#,##0',
            'F' => '#,##0',
            'G' => '#,##0',
        ];
    }

    public function title(): string
    {
        return 'Laporan';
    }
}
