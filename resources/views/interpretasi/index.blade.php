@extends('layouts.app')
@section('title', 'Interpretasi KMS')
@section('page-title', 'Meja 3 — Interpretasi & KMS')

@section('content')
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <i class="bi bi-activity text-primary me-1"></i>
            Kunjungan Sudah Ditimbang — <strong>{{ $period }}</strong>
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
                    <tr><th>NIK</th><th>Nama</th><th>JK</th><th>Usia</th><th>TB</th><th>BB</th><th>Status Gizi</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($visits as $visit)
                    <tr>
                        <td><code class="text-primary">{{ $visit->client->nik }}</code></td>
                        <td class="fw-500">{{ $visit->client->name }}</td>
                        <td>{{ $visit->client->gender }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $visit->kms['age_in_months'] }} bln</span></td>
                        <td>{{ $visit->height ?? '—' }} cm</td>
                        <td>{{ $visit->weight ?? '—' }} kg</td>
                        <td><span class="badge {{ $visit->kms['badge_class'] }}">{{ $visit->kms['status'] }}</span></td>
                        <td>
                            <a href="{{ route('interpretasi.kms', $visit) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-graph-up me-1"></i>KMS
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
