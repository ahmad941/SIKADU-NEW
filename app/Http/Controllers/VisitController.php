<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitRequest;
use App\Models\Client;
use App\Models\PosyanduVisit;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', Carbon::now()->format('Y-m'));

        $visits = PosyanduVisit::with('client')
            ->where('period', $period)
            ->orderByDesc('visited_at')
            ->get();

        $clients = Client::orderBy('name')->get();

        return view('pendaftaran.index', compact('visits', 'clients', 'period'));
    }

    public function store(StoreVisitRequest $request): RedirectResponse
    {
        $visitedAt = Carbon::parse($request->input('visited_at'));
        $period = $visitedAt->format('Y-m');

        PosyanduVisit::create([
            'period' => $period,
            'client_id' => $request->input('client_id'),
            'visited_at' => $visitedAt,
        ]);

        return redirect()
            ->route('pendaftaran.index', ['period' => $period])
            ->with('success', 'Pendaftaran kunjungan berhasil disimpan.');
    }

    public function destroy(PosyanduVisit $visit): RedirectResponse
    {
        $period = $visit->period;
        $visit->delete();

        return redirect()
            ->route('pendaftaran.index', ['period' => $period])
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
