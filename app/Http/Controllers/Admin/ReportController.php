<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ExportsReports;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequest;
use App\Services\Ledger;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    use ExportsReports;

    public function __construct(private Ledger $ledger)
    {
    }

    public function index(Request $request): View
    {
        $report = null;

        if ($request->filled('dari')) {
            $validated = app(ReportRequest::class);
            $report = $this->ledger->report($validated->from(), $validated->to(), $validated->type());
        }

        return view('admin.reports.index', [
            'report' => $report,
            'filters' => [
                'dari' => $request->query('dari', today()->startOfMonth()->toDateString()),
                'sampai' => $request->query('sampai', today()->toDateString()),
                'jenis' => $request->query('jenis'),
                'tanggal_laporan' => $request->query('tanggal_laporan', today()->toDateString()),
            ],
        ]);
    }

    public function pdf(ReportRequest $request): Response
    {
        Audit::log('report.pdf', null, null, $request->validated());

        return $this->pdfResponse($this->ledger->report($request->from(), $request->to(), $request->type()), $request->reportDate());
    }

    public function excel(ReportRequest $request): Response
    {
        Audit::log('report.excel', null, null, $request->validated());

        return $this->excelResponse($this->ledger->report($request->from(), $request->to(), $request->type()), $request->reportDate());
    }
}
