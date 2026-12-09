@extends('layouts.app')

@section('title', 'Master Penyuluhan')
@section('page-title', 'Master Penyuluhan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Daftar Materi Penyuluhan</span>
        <a href="{{ route('master-penyuluhan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Materi
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable w-100">
            <thead>
                <tr>
                    <th width="100">Kode</th>
                    <th>Judul</th>
                    <th>Konten</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td><span class="badge bg-secondary">{{ $item->code }}</span></td>
                    <td>{{ $item->title }}</td>
                    <td>{{ Str::limit(strip_tags($item->content), 100) }}</td>
                    <td>
                        <a href="{{ route('master-penyuluhan.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('master-penyuluhan.destroy', $item) }}" method="POST" class="d-inline form-delete">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
