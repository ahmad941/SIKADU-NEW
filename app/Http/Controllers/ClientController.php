<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::orderBy('name')->get();

        return view('klien.index', compact('clients'));
    }

    public function create(): View
    {
        return view('klien.create');
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        Client::create($request->validated());

        return redirect()->route('klien.index')->with('success', 'Data klien berhasil ditambahkan.');
    }

    public function show(Client $klien): View
    {
        $klien->load(['visits' => fn ($q) => $q->orderByDesc('visited_at')]);

        return view('klien.show', ['client' => $klien]);
    }

    public function edit(Client $klien): View
    {
        return view('klien.edit', ['client' => $klien]);
    }

    public function update(ClientRequest $request, Client $klien): RedirectResponse
    {
        $klien->update($request->validated());

        return redirect()->route('klien.index')->with('success', 'Data klien berhasil diperbarui.');
    }

    public function destroy(Client $klien): RedirectResponse
    {
        $klien->delete();

        return redirect()->route('klien.index')->with('success', 'Data klien berhasil dihapus.');
    }
}
