@extends('layouts.app')

@section('title', 'Edit Master Tindakan')
@section('page-title', 'Edit Master Tindakan')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 640px;">
    <div class="card-body">
        <form action="{{ route('master-tindakan.update', $item) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $item->code) }}" required maxlength="10">
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Tindakan</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required maxlength="64">
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis</label>
                <select name="type" class="form-select" required>
                    <option value="imunisasi" @selected(old('type', $item->type) === 'imunisasi')>Imunisasi</option>
                    <option value="vitamin" @selected(old('type', $item->type) === 'vitamin')>Vitamin</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan (Opsional)</label>
                <input type="text" name="description" class="form-control" value="{{ old('description', $item->description) }}" maxlength="255">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('master-tindakan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
