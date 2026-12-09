<?php

namespace App\Http\Controllers;

use App\Http\Requests\CounselingMasterRequest;
use App\Models\CounselingMaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CounselingMasterController extends Controller
{
    public function index(): View
    {
        $items = CounselingMaster::orderBy('code')->get();

        return view('master-penyuluhan.index', compact('items'));
    }

    public function create(): View
    {
        $nextCode = CounselingMaster::generateNextCode();

        return view('master-penyuluhan.create', compact('nextCode'));
    }

    public function store(CounselingMasterRequest $request): RedirectResponse
    {
        CounselingMaster::create($request->validated());

        return redirect()->route('master-penyuluhan.index')->with('success', 'Master penyuluhan berhasil ditambahkan.');
    }

    public function edit(CounselingMaster $master_penyuluhan): View
    {
        return view('master-penyuluhan.edit', ['item' => $master_penyuluhan]);
    }

    public function update(CounselingMasterRequest $request, CounselingMaster $master_penyuluhan): RedirectResponse
    {
        $master_penyuluhan->update($request->validated());

        return redirect()->route('master-penyuluhan.index')->with('success', 'Master penyuluhan berhasil diperbarui.');
    }

    public function destroy(CounselingMaster $master_penyuluhan): RedirectResponse
    {
        $master_penyuluhan->delete();

        return redirect()->route('master-penyuluhan.index')->with('success', 'Master penyuluhan berhasil dihapus.');
    }
}
