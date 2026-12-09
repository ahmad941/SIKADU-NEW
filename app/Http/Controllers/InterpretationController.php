<?php

namespace App\Http\Controllers;

use App\Models\PosyanduVisit;
use App\Services\KmsService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InterpretationController extends Controller
{
    public function index(Request $request, KmsService $kmsService): View
    {
        $period = $request->input('period', Carbon::now()->format('Y-m'));

        $visits = PosyanduVisit::with('client')
            ->where('period', $period)
            ->where(function ($q) {
                $q->whereNotNull('height')->orWhereNotNull('weight');
            })
            ->orderByDesc('visited_at')
            ->get()
            ->filter(fn (PosyanduVisit $visit) => $visit->isWeighed())
            ->map(function (PosyanduVisit $visit) use ($kmsService) {
                $visit->kms = $kmsService->interpret($visit);

                return $visit;
            });

        return view('interpretasi.index', compact('visits', 'period'));
    }

    public function kms(PosyanduVisit $visit, KmsService $kmsService): View
    {
        $visit->load('client');

        if (! $visit->isWeighed()) {
            abort(404, 'Kunjungan belum ditimbang.');
        }

        $kms = $kmsService->interpret($visit);

        return view('interpretasi.kms', compact('visit', 'kms'));
    }
}
