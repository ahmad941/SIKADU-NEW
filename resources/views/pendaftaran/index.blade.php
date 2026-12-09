@extends('layouts.app')
@section('title', 'Pendaftaran')
@section('page-title', 'Meja 1 — Pendaftaran Kunjungan')

@section('content')
<div class="row g-3">
    {{-- Form Card --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clipboard2-plus-fill text-primary me-2"></i>Form Pendaftaran
            </div>
            <div class="card-body">
                <form action="{{ route('pendaftaran.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Klien (NIK / Nama)</label>
                        <select name="client_id" id="client_id" class="form-select select2" required>
                            <option value="">— Pilih Klien —</option>
                            @foreach($clients as $client)
                            <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                                {{ $client->nik }} — {{ $client->name }}
                            </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-secondary mt-2 w-100"
                            data-bs-toggle="modal" data-bs-target="#clientModal">
                            <i class="bi bi-search me-1"></i> Cari via Tabel
                        </button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Waktu Kunjungan</label>
                        <input type="datetime-local" name="visited_at" class="form-control"
                            value="{{ old('visited_at', now()->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-1"></i> Daftarkan Kunjungan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <i class="bi bi-list-check text-primary me-1"></i>
                    Kunjungan Periode <strong>{{ $period }}</strong>
                    <span class="badge bg-primary ms-1">{{ $visits->count() }}</span>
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
                            <tr><th>Waktu</th><th>NIK</th><th>Nama Balita</th><th>JK</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @foreach($visits as $visit)
                            <tr>
                                <td>{{ $visit->visited_at->format('d/m/Y H:i') }}</td>
                                <td><code class="text-primary">{{ $visit->client->nik }}</code></td>
                                <td class="fw-500">{{ $visit->client->name }}</td>
                                <td><span class="badge {{ $visit->client->gender === 'L' ? 'bg-primary' : '' }}" style="{{ $visit->client->gender === 'P' ? 'background:#ec4899 !important' : '' }}">{{ $visit->client->gender }}</span></td>
                                <td>
                                    <form action="{{ route('pendaftaran.destroy', $visit) }}" method="POST" class="form-delete">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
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

{{-- Modal Pilih Klien --}}
<div class="modal fade" id="clientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-search me-2 text-primary"></i>Pilih Klien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-hover datatable w-100">
                    <thead>
                        <tr><th>NIK</th><th>Nama</th><th>Ibu</th><th width="80">Pilih</th></tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $client)
                        <tr>
                            <td><code>{{ $client->nik }}</code></td>
                            <td>{{ $client->name }}</td>
                            <td class="text-muted">{{ $client->mother_name }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary btn-pick-client" data-id="{{ $client->id }}">
                                    Pilih
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).on('click', '.btn-pick-client', function () {
    $('#client_id').val($(this).data('id')).trigger('change');
    bootstrap.Modal.getInstance(document.getElementById('clientModal')).hide();
});
</script>
@endpush
