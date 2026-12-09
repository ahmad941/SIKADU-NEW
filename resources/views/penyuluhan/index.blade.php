@extends('layouts.app')
@section('title', 'Penyuluhan')
@section('page-title', 'Meja 4 — Penyuluhan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <i class="bi bi-chat-left-text-fill text-primary me-1"></i>
            Kunjungan Periode <strong>{{ $period }}</strong>
        </div>
        <form method="GET" class="d-flex gap-2">
            <input type="month" name="period" class="form-control form-control-sm" value="{{ $period }}" style="width:160px;">
            <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0 w-100">
                <thead>
                    <tr><th>NIK</th><th>Nama Balita</th><th>Materi Penyuluhan</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($visits as $visit)
                    <tr>
                        <td><code class="text-primary">{{ $visit->client->nik }}</code></td>
                        <td class="fw-500">{{ $visit->client->name }}</td>
                        <td class="text-muted small">{{ $visit->counselings->pluck('title')->implode(', ') ?: '—' }}</td>
                        <td>
                            @if($visit->isCounseled())
                                <span class="badge" style="background:#dcfce7;color:#15803d;"><i class="bi bi-check-circle-fill me-1"></i>Sudah</span>
                            @else
                                <span class="badge" style="background:#fef9c3;color:#a16207;"><i class="bi bi-clock me-1"></i>Belum</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('penyuluhan.edit', $visit) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil-square me-1"></i>Input
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
