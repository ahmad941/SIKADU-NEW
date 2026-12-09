@extends('layouts.app')

@section('title', 'Edit Master Penyuluhan')
@section('page-title', 'Edit Master Penyuluhan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('master-penyuluhan.update', $item) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3" style="max-width: 240px;">
                <label class="form-label">Kode</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $item->code) }}" required maxlength="10">
            </div>
            <div class="mb-3">
                <label class="form-label">Judul Penyuluhan</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $item->title) }}" required maxlength="128">
            </div>
            <div class="mb-3">
                <label class="form-label">Konten</label>
                <textarea name="content" class="form-control summernote" required>{{ old('content', $item->content) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('master-penyuluhan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
