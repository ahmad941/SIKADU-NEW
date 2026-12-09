<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tahunan Posyandu - {{ $year }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 6px; margin-bottom: 12px; }
        .header h2 { margin: 0; font-size: 14px; }
        .header p { margin: 2px 0 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 3px 4px; text-align: center; }
        th { background: #e9ecef; }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <div class="header">
        <h2>REKAPITULASI TAHUNAN POSYANDU (SI-KADU)</h2>
        <p>Tahun {{ $year }} &mdash; Matriks Tinggi Badan (TB) &amp; Berat Badan (BB) Januari s/d Desember</p>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" width="24">No</th>
                <th rowspan="2" width="90">NIK</th>
                <th rowspan="2" width="120">Nama Balita</th>
                <th rowspan="2" width="24">JK</th>
                @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] as $bulan)
                    <th colspan="2">{{ $bulan }}</th>
                @endforeach
            </tr>
            <tr>
                @for($m = 1; $m <= 12; $m++)
                    <th>TB</th>
                    <th>BB</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @forelse($clients as $index => $client)
                @php
                    $visitsByPeriod = $client->visits->keyBy('period');
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $client->nik }}</td>
                    <td class="text-left">{{ $client->name }}</td>
                    <td>{{ $client->gender }}</td>
                    @for($m = 1; $m <= 12; $m++)
                        @php
                            $periodKey = sprintf('%s-%02d', $year, $m);
                            $visit = $visitsByPeriod->get($periodKey);
                        @endphp
                        <td>{{ $visit?->height ?? '-' }}</td>
                        <td>{{ $visit?->weight ?? '-' }}</td>
                    @endfor
                </tr>
            @empty
                <tr>
                    <td colspan="28">Tidak ada data kunjungan pada tahun {{ $year }}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
