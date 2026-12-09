@extends('layouts.app')

@section('title', 'Edit Klien')
@section('page-title', 'Edit Biodata Klien')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 720px;">
    <div class="card-body">
        <form action="{{ route('klien.update', $client) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik', $client->nik) }}" required maxlength="18">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Balita</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $client->name) }}" required maxlength="64">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select" required>
                        <option value="L" @selected(old('gender', $client->gender) === 'L')>Laki-laki (L)</option>
                        <option value="P" @selected(old('gender', $client->gender) === 'P')>Perempuan (P)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place', $client->birth_place) }}" required maxlength="64">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $client->birth_date->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $client->father_name) }}" required maxlength="64">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name', $client->mother_name) }}" required maxlength="64">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="2" required maxlength="255">{{ old('address', $client->address) }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('klien.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
