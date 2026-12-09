@extends('layouts.app')
@section('title', 'Input Tindakan')
@section('page-title', 'Meja 5 — Input Tindakan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:38px;height:38px;border-radius:10px;background:#ef44441a;display:flex;align-items:center;justify-content:center;color:#ef4444;font-size:1.1rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $visit->client->name }}</div>
                        <div class="text-muted small">{{ $visit->client->nik }} &mdash; Periode {{ $visit->period }}</div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('tindakan.update', $visit) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="row g-4">
                        @foreach(['imunisasi' => ['label' => '💉 Imunisasi', 'color' => '#6366f1'], 'vitamin' => ['label' => '🌿 Vitamin', 'color' => '#10b981']] as $type => $conf)
                        <div class="col-md-6">
                            <div class="p-3 rounded-3" style="background:#f8fafc;border:1.5px solid #f1f5f9;">
                                <h6 class="fw-bold mb-3" style="color:{{ $conf['color'] }}">{{ $conf['label'] }}</h6>
                                @foreach($actionMasters->where('type', $type) as $action)
                                <div class="form-check mb-2 p-2 rounded-2" style="background:#fff;border:1px solid #f1f5f9;">
                                    <input class="form-check-input" type="checkbox"
                                        name="action_master_ids[]" value="{{ $action->id }}"
                                        id="action_{{ $action->id }}"
                                        @checked(in_array($action->id, old('action_master_ids', $selectedIds)))
                                        style="border-color:{{ $conf['color'] }}">
                                    <label class="form-check-label d-flex align-items-center gap-2" for="action_{{ $action->id }}">
                                        <span class="badge" style="background:{{ $conf['color'] }}1a;color:{{ $conf['color'] }};font-weight:600;">{{ $action->code }}</span>
                                        {{ $action->name }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-check-circle me-1"></i>Simpan</button>
                        <a href="{{ route('tindakan.index', ['period' => $visit->period]) }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
