@extends('layouts.app')
@section('title', 'Penimbangan')
@section('page-title', 'Meja 2 — Penimbangan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <i class="bi bi-graph-up-arrow text-primary me-1"></i>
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
                    <tr>
                        <th>NIK</th><th>Nama Balita</th>
                        <th>TB (cm)</th><th>BB (kg)</th>
                        <th>Status</th><th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visits as $visit)
                    <tr>
                        <td><code class="text-primary">{{ $visit->client->nik }}</code></td>
                        <td class="fw-500">{{ $visit->client->name }}</td>
                        <td>{{ $visit->height ?? '—' }}</td>
                        <td>{{ $visit->weight ?? '—' }}</td>
                        <td>
                            @if($visit->isWeighed())
                                <span class="badge" style="background:#dcfce7;color:#15803d;"><i class="bi bi-check-circle-fill me-1"></i>Sudah</span>
                            @else
                                <span class="badge" style="background:#fef9c3;color:#a16207;"><i class="bi bi-clock me-1"></i>Belum</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('penimbangan.edit', $visit) }}" class="btn btn-sm btn-primary">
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
