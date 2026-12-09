@extends('layouts.app')

@section('title', 'Detail Klien')
@section('page-title', 'Detail Biodata Klien')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="140">NIK</th><td>: {{ $client->nik }}</td></tr>
                    <tr><th>Nama</th><td>: {{ $client->name }} ({{ $client->gender }})</td></tr>
                    <tr><th>TTL</th><td>: {{ $client->birth_place }}, {{ $client->birth_date->format('d/m/Y') }}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="140">Usia</th><td>: {{ $client->getFormattedAge() }}</td></tr>
                    <tr><th>Orang Tua</th><td>: {{ $client->father_name }} / {{ $client->mother_name }}</td></tr>
                    <tr><th>Alamat</th><td>: {{ $client->address }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Riwayat Kunjungan</div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable w-100">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Waktu Kunjungan</th>
                    <th>TB (cm)</th>
                    <th>BB (kg)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($client->visits as $visit)
                <tr>
                    <td>{{ $visit->period }}</td>
                    <td>{{ $visit->visited_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $visit->height ?? '-' }}</td>
                    <td>{{ $visit->weight ?? '-' }}</td>
                    <td>
                        @if($visit->isWeighed())
                            <a href="{{ route('interpretasi.kms', $visit) }}" class="btn btn-sm btn-outline-primary">KMS</a>
                        @endif
                        <a href="{{ route('laporan.bulanan', $visit) }}" target="_blank" class="btn btn-sm btn-outline-danger">PDF</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
