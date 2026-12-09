@extends('layouts.app')

@section('title', 'Tambah Klien')
@section('page-title', 'Tambah Biodata Klien')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <form action="{{ route('klien.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik') }}" required maxlength="18">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Balita</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="64">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select" required>
                        <option value="L" @selected(old('gender') === 'L')>Laki-laki (L)</option>
                        <option value="P" @selected(old('gender') === 'P')>Perempuan (P)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place') }}" required maxlength="64">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" required maxlength="64">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}" required maxlength="64">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="2" required maxlength="255">{{ old('address') }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('klien.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
