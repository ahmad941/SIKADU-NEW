<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateWeighingRequest;
use App\Models\PosyanduVisit;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WeighingController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', Carbon::now()->format('Y-m'));

        $visits = PosyanduVisit::with('client')
            ->where('period', $period)
            ->orderByDesc('visited_at')
            ->get();

        return view('penimbangan.index', compact('visits', 'period'));
    }

    public function edit(PosyanduVisit $visit): View
    {
        $visit->load('client');

        return view('penimbangan.edit', compact('visit'));
    }

    public function update(UpdateWeighingRequest $request, PosyanduVisit $visit): RedirectResponse
    {
        $visit->update($request->validated());

        return redirect()
            ->route('penimbangan.index', ['period' => $visit->period])
            ->with('success', 'Data penimbangan berhasil disimpan.');
    }
}
