@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ─── STAT CARDS ──────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value">{{ $totalClients }}</div>
            <div class="stat-label">Total Klien Terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #06b6d4, #0891b2);">
            <div class="stat-icon"><i class="bi bi-clipboard2-check-fill"></i></div>
            <div class="stat-value">{{ $totalMonthlyVisits }}</div>
            <div class="stat-label">Kunjungan {{ $currentPeriod }}</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-value">{{ $weighedCount }}</div>
            <div class="stat-label">Sudah Ditimbang</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-value">{{ $unweighedCount }}</div>
            <div class="stat-label">Belum Ditimbang</div>
        </div>
    </div>
</div>

{{-- ─── CHARTS ──────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="mb-0">📈 Tren Kunjungan Bulanan</h6>
                    <small class="text-muted">12 Bulan Terakhir</small>
                </div>
            </div>
            <div class="card-body">
                <div id="trendChart" style="height:300px;"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0">🥗 Distribusi Status Gizi</h6>
                <small class="text-muted">Periode {{ $currentPeriod }}</small>
            </div>
            <div class="card-body">
                <div id="statusChart" style="height:300px;"></div>
            </div>
        </div>
    </div>
</div>

{{-- ─── QUICK ACCESS CARDS ──────────────────────────────── --}}
<h6 class="fw-semibold text-muted mb-3 text-uppercase small ls-1">⚡ Akses Cepat Alur 5 Meja</h6>
<div class="row g-3">
    @php
        $menus = [
            ['icon'=>'bi-clipboard2-check-fill','label'=>'Meja 1','desc'=>'Pendaftaran','route'=>'pendaftaran.index','color'=>'#6366f1'],
            ['icon'=>'bi-graph-up-arrow','label'=>'Meja 2','desc'=>'Penimbangan','route'=>'penimbangan.index','color'=>'#06b6d4'],
            ['icon'=>'bi-activity','label'=>'Meja 3','desc'=>'KMS & Interpretasi','route'=>'interpretasi.index','color'=>'#10b981'],
            ['icon'=>'bi-chat-left-text-fill','label'=>'Meja 4','desc'=>'Penyuluhan','route'=>'penyuluhan.index','color'=>'#f59e0b'],
            ['icon'=>'bi-capsule-pill','label'=>'Meja 5','desc'=>'Tindakan','route'=>'tindakan.index','color'=>'#ef4444'],
            ['icon'=>'bi-file-earmark-pdf-fill','label'=>'Laporan','desc'=>'Cetak PDF','route'=>'laporan.index','color'=>'#8b5cf6'],
        ];
    @endphp
    @foreach($menus as $menu)
    <div class="col-6 col-md-4 col-xl-2">
        <a href="{{ route($menu['route']) }}" class="text-decoration-none">
            <div class="card text-center p-3 h-100 quick-card">
                <div style="width:48px;height:48px;border-radius:14px;background:{{ $menu['color'] }}1a;display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem;font-size:1.3rem;color:{{ $menu['color'] }};">
                    <i class="bi {{ $menu['icon'] }}"></i>
                </div>
                <div style="font-size:0.65rem;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;font-weight:700;">{{ $menu['label'] }}</div>
                <div style="font-size:0.82rem;font-weight:600;color:#1e293b;margin-top:2px;">{{ $menu['desc'] }}</div>
            </div>
        </a>
    </div>
    @endforeach
</div>

@endsection

@push('styles')
<style>
    .quick-card { transition: transform .2s, box-shadow .2s; cursor: pointer; }
    .quick-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,.1) !important;
    }
</style>
@endpush

@push('scripts')
<script>
Highcharts.chart('trendChart', {
    chart: { type: 'area', backgroundColor: 'transparent', style: { fontFamily: 'Inter, sans-serif' } },
    title: { text: null },
    xAxis: {
        categories: @json($trendLabels),
        labels: { style: { color: '#94a3b8', fontSize: '11px' } },
        lineColor: '#f1f5f9', tickColor: 'transparent'
    },
    yAxis: {
        title: { text: null }, allowDecimals: false,
        gridLineColor: '#f1f5f9',
        labels: { style: { color: '#94a3b8', fontSize: '11px' } }
    },
    tooltip: { backgroundColor: '#1e293b', style: { color: '#fff' }, borderRadius: 10, borderWidth: 0 },
    series: [{
        name: 'Kunjungan',
        data: @json($trendCounts),
        color: '#6366f1',
        fillColor: { linearGradient: { x1:0, y1:0, x2:0, y2:1 }, stops: [[0,'rgba(99,102,241,.3)'],[1,'rgba(99,102,241,.02)']] },
        lineWidth: 2.5, marker: { fillColor: '#fff', lineWidth: 2, lineColor: '#6366f1', radius: 4 }
    }],
    legend: { enabled: false }, credits: { enabled: false }
});

Highcharts.chart('statusChart', {
    chart: { type: 'pie', backgroundColor: 'transparent', style: { fontFamily: 'Inter, sans-serif' } },
    title: { text: null },
    colors: ['#ef4444','#f59e0b','#10b981','#06b6d4','#8b5cf6'],
    series: [{
        name: 'Jumlah',
        colorByPoint: true,
        innerSize: '55%',
        data: [
            @foreach($statusCounts as $label => $count)
                { name: @json($label), y: {{ $count }} },
            @endforeach
        ]
    }],
    tooltip: { backgroundColor: '#1e293b', style: { color: '#fff' }, borderRadius: 10, borderWidth: 0 },
    plotOptions: { pie: { dataLabels: { style: { fontFamily: 'Inter', fontSize: '11px' } } } },
    legend: { itemStyle: { fontFamily: 'Inter', fontSize: '12px' } },
    credits: { enabled: false }
});
</script>
@endpush
