<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PosyanduVisit;
use App\Services\KmsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', Carbon::now()->format('Y-m'));
        $year = $request->input('year', Carbon::now()->format('Y'));

        $visits = PosyanduVisit::with(['client', 'counselings', 'actions'])
            ->where('period', $period)
            ->orderByDesc('visited_at')
            ->get();

        return view('laporan.index', compact('visits', 'period', 'year'));
    }

    public function printMonthly(PosyanduVisit $visit, KmsService $kmsService): Response
    {
        $visit->load(['client', 'counselings', 'actions']);
        $kms = $kmsService->interpret($visit);

        $pdf = Pdf::loadView('laporan.monthly-pdf', compact('visit', 'kms'))
            ->setPaper('a4', 'portrait');

        $filename = "laporan-bulanan-{$visit->period}-{$visit->client->nik}.pdf";

        return $pdf->stream($filename);
    }

    public function printAnnual(Request $request): Response
    {
        $year = $request->input('year', Carbon::now()->format('Y'));

        $clients = Client::whereHas('visits', fn ($q) => $q->where('period', 'like', "{$year}-%"))
            ->with(['visits' => fn ($q) => $q->where('period', 'like', "{$year}-%")])
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('laporan.annual-pdf', compact('clients', 'year'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream("laporan-tahunan-{$year}.pdf");
    }
}
