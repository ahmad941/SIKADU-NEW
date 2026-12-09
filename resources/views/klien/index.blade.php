@extends('layouts.app')
@section('title', 'Klien')
@section('page-title', 'Meja 1 — Biodata Klien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0">Daftar Klien Balita</h5>
        <p class="text-muted small mb-0">Total {{ $clients->count() }} klien terdaftar</p>
    </div>
    <a href="{{ route('klien.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Klien
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0 w-100">
                <thead>
                    <tr>
                        <th>NIK</th><th>Nama Balita</th><th>JK</th>
                        <th>Tanggal Lahir</th><th>Usia</th>
                        <th>Ayah / Ibu</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <td><code class="text-primary">{{ $client->nik }}</code></td>
                        <td class="fw-500">{{ $client->name }}</td>
                        <td>
                            <span class="badge {{ $client->gender === 'L' ? 'bg-primary' : 'bg-pink' }}" style="{{ $client->gender === 'P' ? 'background:#ec4899 !important' : '' }}">
                                {{ $client->gender === 'L' ? '♂ L' : '♀ P' }}
                            </span>
                        </td>
                        <td>{{ $client->birth_date->format('d/m/Y') }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $client->getFormattedAge() }}</span></td>
                        <td class="text-muted small">{{ $client->father_name }} / {{ $client->mother_name }}</td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                                <a href="{{ route('klien.show', $client) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('klien.edit', $client) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('klien.destroy', $client) }}" method="POST" class="form-delete d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
