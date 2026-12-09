@extends('layouts.app')
@section('title', 'Laporan PDF')
@section('page-title', 'Pelaporan')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card" style="border-top:4px solid #8b5cf6 !important;">
            <div class="card-header"><i class="bi bi-calendar-year text-purple me-2" style="color:#8b5cf6;"></i>Laporan Tahunan (Landscape)</div>
            <div class="card-body">
                <p class="text-muted small">Rekapitulasi matriks TB & BB seluruh klien dalam satu tahun.</p>
                <form action="{{ route('laporan.tahunan') }}" method="GET" target="_blank">
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="year" class="form-control" value="{{ $year }}" min="2000" max="2100" required>
                    </div>
                    <button type="submit" class="btn w-100 fw-semibold text-white" style="background:#8b5cf6;">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF Tahunan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i>
                    Laporan Bulanan — <strong>{{ $period }}</strong>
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
                            <tr><th>NIK</th><th>Nama Balita</th><th>TB</th><th>BB</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @foreach($visits as $visit)
                            <tr>
                                <td><code class="text-primary">{{ $visit->client->nik }}</code></td>
                                <td class="fw-500">{{ $visit->client->name }}</td>
                                <td>{{ $visit->height ?? '—' }} cm</td>
                                <td>{{ $visit->weight ?? '—' }} kg</td>
                                <td>
                                    <a href="{{ route('laporan.bulanan', $visit) }}" target="_blank" class="btn btn-sm btn-danger">
                                        <i class="bi bi-printer me-1"></i>Cetak PDF
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
