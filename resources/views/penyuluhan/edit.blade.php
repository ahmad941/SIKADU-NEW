@extends('layouts.app')
@section('title', 'Input Penyuluhan')
@section('page-title', 'Meja 4 — Input Penyuluhan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:38px;height:38px;border-radius:10px;background:#f59e0b1a;display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:1.1rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $visit->client->name }}</div>
                        <div class="text-muted small">{{ $visit->client->nik }} &mdash; Periode {{ $visit->period }}</div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('penyuluhan.update', $visit) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Materi Penyuluhan</label>
                        <select name="counseling_master_ids[]" class="form-select select2" multiple required>
                            @foreach($counselingMasters as $master)
                            <option value="{{ $master->id }}" @selected(in_array($master->id, old('counseling_master_ids', $selectedIds)))>
                                {{ $master->code }} — {{ $master->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Penyuluhan</label>
                        <textarea name="counseling_note" class="form-control" rows="4" placeholder="Tuliskan catatan penyuluhan..." required>{{ old('counseling_note', $visit->counseling_note) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-check-circle me-1"></i>Simpan</button>
                        <a href="{{ route('penyuluhan.index', ['period' => $visit->period]) }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
