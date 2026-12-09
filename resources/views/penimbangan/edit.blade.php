@extends('layouts.app')
@section('title', 'Input Penimbangan')
@section('page-title', 'Meja 2 — Input Penimbangan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:38px;height:38px;border-radius:10px;background:#6366f11a;display:flex;align-items:center;justify-content:center;color:#6366f1;font-size:1.1rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $visit->client->name }}</div>
                        <div class="text-muted small">{{ $visit->client->nik }} &mdash; Periode {{ $visit->period }}</div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('penimbangan.update', $visit) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Tinggi Badan</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="200" name="height" class="form-control"
                                    value="{{ old('height', $visit->height) }}" placeholder="0.00" required>
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Berat Badan</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="100" name="weight" class="form-control"
                                    value="{{ old('weight', $visit->weight) }}" placeholder="0.00" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-check-circle me-1"></i> Simpan
                        </button>
                        <a href="{{ route('penimbangan.index', ['period' => $visit->period]) }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
