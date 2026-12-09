<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateActionRequest;
use App\Models\ActionMaster;
use App\Models\PosyanduVisit;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActionController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->input('period', Carbon::now()->format('Y-m'));

        $visits = PosyanduVisit::with(['client', 'actions'])
            ->where('period', $period)
            ->orderByDesc('visited_at')
            ->get();

        return view('tindakan.index', compact('visits', 'period'));
    }

    public function edit(PosyanduVisit $visit): View
    {
        $visit->load(['client', 'actions']);
        $actionMasters = ActionMaster::orderBy('type')->orderBy('code')->get();
        $selectedIds = $visit->actions->pluck('id')->all();

        return view('tindakan.edit', compact('visit', 'actionMasters', 'selectedIds'));
    }

    public function update(UpdateActionRequest $request, PosyanduVisit $visit): RedirectResponse
    {
        $actionIds = $request->validated('action_master_ids', []);
        $visit->actions()->sync($actionIds);

        return redirect()
            ->route('tindakan.index', ['period' => $visit->period])
            ->with('success', 'Data tindakan berhasil disimpan.');
    }
}
