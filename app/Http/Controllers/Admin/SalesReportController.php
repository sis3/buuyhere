<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SalesReport;
use App\Support\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $report = SalesReport::fromRequest($request->only('from', 'to', 'scope'));

        return view('admin.reports.sales', [
            'report' => $report->build(),
            'filters' => [
                'from' => $report->from->format('Y-m-d'),
                'to' => $report->to->format('Y-m-d'),
                'scope' => $report->statusFilter,
            ],
            'scopes' => SalesReport::STATUS_FILTERS,
        ]);
    }

    /** Téléchargement du rapport en PDF (mêmes filtres que la page). ?inline=1 pour l'ouvrir dans le navigateur. */
    public function pdf(Request $request)
    {
        $report = SalesReport::fromRequest($request->only('from', 'to', 'scope'));

        $pdf = Pdf::loadView('admin.reports.sales-pdf', [
            'report' => $report->build(),
            'shop' => config('shop'),
            'logo' => Invoice::logoDataUri(),
        ])->setPaper('a4');

        $filename = sprintf('rapport-ventes_%s_%s.pdf', $report->from->format('Y-m-d'), $report->to->format('Y-m-d'));

        return $request->boolean('inline') ? $pdf->stream($filename) : $pdf->download($filename);
    }
}
