<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PosyanduVisit;
use App\Services\KmsService;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(KmsService $kmsService): View
    {
        $currentPeriod = Carbon::now()->format('Y-m');

        $totalClients = Client::count();
        $monthlyVisits = PosyanduVisit::where('period', $currentPeriod)->get();
        $totalMonthlyVisits = $monthlyVisits->count();
        $weighedCount = $monthlyVisits->filter(fn (PosyanduVisit $visit) => $visit->isWeighed())->count();
        $unweighedCount = $totalMonthlyVisits - $weighedCount;

        // 12-month trend
        $trendLabels = [];
        $trendCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $period = $month->format('Y-m');
            $trendLabels[] = $month->translatedFormat('M Y');
            $trendCounts[] = PosyanduVisit::where('period', $period)->count();
        }

        // Nutritional status distribution for current month
        $statusCounts = [
            'Gizi Buruk' => 0,
            'Gizi Kurang' => 0,
            'Gizi Baik/Normal' => 0,
            'Berisiko Gizi Lebih' => 0,
            'Gizi Lebih/Obesitas' => 0,
        ];

        $weighedVisits = PosyanduVisit::with('client')
            ->where('period', $currentPeriod)
            ->where(function ($q) {
                $q->whereNotNull('height')->orWhereNotNull('weight');
            })
            ->get();

        foreach ($weighedVisits as $visit) {
            if ($visit->weight !== null && $visit->client) {
                $result = $kmsService->interpret($visit);
                if (isset($statusCounts[$result['status']])) {
                    $statusCounts[$result['status']]++;
                }
            }
        }

        return view('dashboard.index', compact(
            'currentPeriod',
            'totalClients',
            'totalMonthlyVisits',
            'weighedCount',
            'unweighedCount',
            'trendLabels',
            'trendCounts',
            'statusCounts'
        ));
    }
}
