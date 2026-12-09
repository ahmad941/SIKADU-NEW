<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan Posyandu - {{ $visit->period }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 16px; }
        .header h2 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0 0; font-size: 11px; }
        .section-title { font-weight: bold; background: #f0f0f0; padding: 5px 8px; margin: 14px 0 6px; border-left: 3px solid #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-table td { padding: 4px 6px; vertical-align: top; }
        .data-table th, .data-table td { border: 1px solid #444; padding: 6px; text-align: left; }
        .data-table th { background: #e9ecef; }
        .signature { margin-top: 36px; width: 100%; }
        .signature td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SISTEM INFORMASI POSYANDU (SI-KADU)</h2>
        <p>Laporan Pemeriksaan Bulanan Balita &mdash; Periode {{ $visit->period }}</p>
    </div>

    <div class="section-title">Biodata Klien</div>
    <table class="info-table">
        <tr>
            <td width="130">NIK</td><td>: {{ $visit->client->nik }}</td>
            <td width="130">Tanggal Kunjungan</td><td>: {{ $visit->visited_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Nama Balita</td><td>: {{ $visit->client->name }} ({{ $visit->client->gender }})</td>
            <td>Usia</td><td>: {{ $kms['formatted_age'] }}</td>
        </tr>
        <tr>
            <td>Orang Tua</td><td>: {{ $visit->client->father_name }} / {{ $visit->client->mother_name }}</td>
            <td>Alamat</td><td>: {{ $visit->client->address }}</td>
        </tr>
    </table>

    <div class="section-title">Hasil Penimbangan &amp; Status Gizi</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tinggi Badan</th>
                <th>Berat Badan</th>
                <th>Usia (Bulan)</th>
                <th>Status Gizi (WHO BB/U)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $visit->height !== null ? $visit->height . ' cm' : '-' }}</td>
                <td>{{ $visit->weight !== null ? $visit->weight . ' kg' : '-' }}</td>
                <td>{{ $kms['age_in_months'] }} bulan</td>
                <td><strong>{{ $kms['status'] }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Penyuluhan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="80">Kode</th>
                <th>Materi Penyuluhan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visit->counselings as $counseling)
                <tr>
                    <td>{{ $counseling->code }}</td>
                    <td>{{ $counseling->title }}</td>
                </tr>
            @empty
                <tr><td colspan="2">Tidak ada penyuluhan tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p><strong>Catatan Penyuluhan:</strong> {{ $visit->counseling_note ?: '-' }}</p>

    <div class="section-title">Tindakan (Imunisasi &amp; Vitamin)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th width="80">Kode</th>
                <th>Nama Tindakan</th>
                <th width="100">Jenis</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visit->actions as $action)
                <tr>
                    <td>{{ $action->code }}</td>
                    <td>{{ $action->name }}</td>
                    <td>{{ ucfirst($action->type) }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Tidak ada tindakan tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature">
        <tr>
            <td>Mengetahui,<br>Ketua Posyandu<br><br><br><br>(_______________________)</td>
            <td>Petugas / Kader,<br>{{ now()->format('d/m/Y') }}<br><br><br><br>(_______________________)</td>
        </tr>
    </table>
</body>
</html>
