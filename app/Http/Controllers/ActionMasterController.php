<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionMasterRequest;
use App\Models\ActionMaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ActionMasterController extends Controller
{
    public function index(): View
    {
        $items = ActionMaster::orderBy('code')->get();

        return view('master-tindakan.index', compact('items'));
    }

    public function create(): View
    {
        $nextCode = ActionMaster::generateNextCode();

        return view('master-tindakan.create', compact('nextCode'));
    }

    public function store(ActionMasterRequest $request): RedirectResponse
    {
        ActionMaster::create($request->validated());

        return redirect()->route('master-tindakan.index')->with('success', 'Master tindakan berhasil ditambahkan.');
    }

    public function edit(ActionMaster $master_tindakan): View
    {
        return view('master-tindakan.edit', ['item' => $master_tindakan]);
    }

    public function update(ActionMasterRequest $request, ActionMaster $master_tindakan): RedirectResponse
    {
        $master_tindakan->update($request->validated());

        return redirect()->route('master-tindakan.index')->with('success', 'Master tindakan berhasil diperbarui.');
    }

    public function destroy(ActionMaster $master_tindakan): RedirectResponse
    {
        $master_tindakan->delete();

        return redirect()->route('master-tindakan.index')->with('success', 'Master tindakan berhasil dihapus.');
    }
}
