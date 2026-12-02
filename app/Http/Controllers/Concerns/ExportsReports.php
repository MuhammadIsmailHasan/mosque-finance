<?php

namespace App\Http\Controllers\Concerns;

use App\Exports\ReportExport;
use App\Models\Setting;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

trait ExportsReports
{
    protected function reportData(array $report, Carbon $reportDate): array
    {
        $typeLabel = $report['type'] ? Transaction::TYPES[$report['type']] : null;

        return [
            'report' => $report,
            'reportDate' => $reportDate,
            'title' => 'LAPORAN KEUANGAN KAS MUSHOLLA'.($typeLabel ? ' ('.mb_strtoupper($typeLabel).')' : ''),
            'ketua' => Setting::read('ketua_name'),
            'bendahara' => Setting::read('bendahara_name'),
        ];
    }

    protected function fileName(array $report): string
    {
        return 'laporan-kas-'.$report['from']->format('Ymd').'-'.$report['to']->format('Ymd');
    }

    protected function pdfResponse(array $report, Carbon $reportDate): Response
    {
        return Pdf::loadView('reports.pdf', $this->reportData($report, $reportDate))
            ->setPaper('a4')
            ->stream($this->fileName($report).'.pdf');
    }

    protected function excelResponse(array $report, Carbon $reportDate): Response
    {
        return Excel::download(new ReportExport($this->reportData($report, $reportDate)), $this->fileName($report).'.xlsx');
    }
}
