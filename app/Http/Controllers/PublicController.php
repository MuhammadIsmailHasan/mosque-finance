<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ExportsReports;
use App\Services\Ledger;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PublicController extends Controller
{
    use ExportsReports;

    public function __construct(private Ledger $ledger)
    {
    }

    public function index(Request $request): Response
    {
        $month = $this->resolveMonth($request->query('bulan'));

        return response()
            ->view('public.home', [
                'summary' => $this->ledger->monthlySummary($month),
                'months' => $this->monthOptions(),
            ])
            ->header('X-LiteSpeed-Cache-Control', 'public,max-age=600');
    }

    public function pdf(Request $request): Response
    {
        return $this->pdfResponse($this->monthReport($request), today());
    }

    public function excel(Request $request): Response
    {
        return $this->excelResponse($this->monthReport($request), today());
    }

    private function monthReport(Request $request): array
    {
        $month = $this->resolveMonth($request->query('bulan'));
        return $this->ledger->report($month, $this->monthEnd($month));
    }
}
