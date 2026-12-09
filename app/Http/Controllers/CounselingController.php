<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCounselingRequest;
use App\Models\CounselingMaster;
use App\Models\PosyanduVisit;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CounselingController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', Carbon::now()->format('Y-m'));

        $visits = PosyanduVisit::with(['client', 'counselings'])
            ->where('period', $period)
            ->orderByDesc('visited_at')
            ->get();

        return view('penyuluhan.index', compact('visits', 'period'));
    }

    public function edit(PosyanduVisit $visit): View
    {
        $visit->load(['client', 'counselings']);
        $counselingMasters = CounselingMaster::orderBy('code')->get();
        $selectedIds = $visit->counselings->pluck('id')->all();

        return view('penyuluhan.edit', compact('visit', 'counselingMasters', 'selectedIds'));
    }

    public function update(UpdateCounselingRequest $request, PosyanduVisit $visit): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($visit, $validated) {
            $visit->update([
                'counseling_note' => $validated['counseling_note'],
            ]);

            $visit->counselings()->sync($validated['counseling_master_ids']);
        });

        return redirect()
            ->route('penyuluhan.index', ['period' => $visit->period])
            ->with('success', 'Data penyuluhan berhasil disimpan.');
    }
}
