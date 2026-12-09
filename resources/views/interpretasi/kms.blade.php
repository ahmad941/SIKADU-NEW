@extends('layouts.app')
@section('title', 'Grafik KMS')
@section('page-title', 'Meja 3 — Kartu Menuju Sehat (KMS)')

@section('content')

{{-- Info Row --}}
<div class="row g-3 mb-3">
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-person-fill text-primary me-2"></i>Informasi Klien</div>
            <div class="card-body">
                <div class="row g-2 small">
                    <div class="col-6"><span class="text-muted">Nama</span><div class="fw-semibold">{{ $visit->client->name }}</div></div>
                    <div class="col-6"><span class="text-muted">NIK</span><div><code>{{ $visit->client->nik }}</code></div></div>
                    <div class="col-6"><span class="text-muted">Jenis Kelamin</span><div>{{ $visit->client->gender === 'L' ? 'Laki-laki ♂' : 'Perempuan ♀' }}</div></div>
                    <div class="col-6"><span class="text-muted">Usia Saat Timbang</span><div>{{ $kms['formatted_age'] }}</div></div>
                    <div class="col-6"><span class="text-muted">Tinggi Badan</span><div class="fw-semibold">{{ $visit->height ?? '—' }} cm</div></div>
                    <div class="col-6"><span class="text-muted">Berat Badan</span><div class="fw-semibold">{{ $visit->weight ?? '—' }} kg</div></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-clipboard-data-fill text-primary me-2"></i>Status Gizi</div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center">
                <span class="badge fs-6 py-2 px-4 {{ $kms['badge_class'] }} mb-3" style="border-radius:12px;">
                    {{ $kms['status'] }}
                </span>
                @if($kms['standard'])
                <div class="small text-muted w-100">
                    <div class="d-flex justify-content-between border-top pt-2 mt-1">
                        <span>Median ({{ $kms['age_in_months'] }} bln, {{ $visit->client->gender }})</span>
                        <strong>{{ $kms['standard']->median }} kg</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Ambang -2 SD</span><strong class="text-warning">{{ $kms['standard']->sd_min_2 }} kg</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Ambang +2 SD</span><strong class="text-info">{{ $kms['standard']->sd_plus_2 }} kg</strong>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Chart Card --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <i class="bi bi-graph-up text-primary me-2"></i>
            Grafik KMS WHO — {{ $visit->client->gender === 'L' ? 'Laki-laki (0–60 Bulan)' : 'Perempuan (0–60 Bulan)' }}
        </div>
        <a href="{{ route('interpretasi.index', ['period' => $visit->period]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-2 p-md-4">
        <div id="kmsChart" style="height:420px;"></div>
    </div>
</div>

@endsection

@push('scripts')
<script>
Highcharts.chart('kmsChart', {
    chart: { backgroundColor: 'transparent', style: { fontFamily: 'Inter, sans-serif' } },
    title: { text: null },
    xAxis: {
        title: { text: 'Umur (Bulan)', style: { color: '#64748b', fontWeight: '600' } },
        min: 0, max: 60, tickInterval: 6,
        lineColor: '#e2e8f0', gridLineColor: '#f1f5f9',
        labels: { style: { color: '#94a3b8' } }
    },
    yAxis: {
        title: { text: 'Berat Badan (kg)', style: { color: '#64748b', fontWeight: '600' } },
        gridLineColor: '#f1f5f9',
        labels: { style: { color: '#94a3b8' } }
    },
    tooltip: {
        backgroundColor: '#1e293b', style: { color: '#fff' },
        borderRadius: 10, borderWidth: 0, shared: false,
        pointFormat: '<span style="color:{series.color}">\u25CF</span> {series.name}: <b>{point.y} kg</b><br/>'
    },
    legend: {
        itemStyle: { fontFamily: 'Inter', fontSize: '11px', color: '#374151' },
        layout: 'horizontal', align: 'center'
    },
    series: @json($kms['chart_series']),
    credits: { enabled: false }
});
</script>
@endpush
