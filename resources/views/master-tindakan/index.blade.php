@extends('layouts.app')

@section('title', 'Master Tindakan')
@section('page-title', 'Master Tindakan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Daftar Tindakan (Imunisasi & Vitamin)</span>
        <a href="{{ route('master-tindakan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Tindakan
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover datatable w-100">
            <thead>
                <tr>
                    <th width="100">Kode</th>
                    <th>Nama Tindakan</th>
                    <th width="120">Jenis</th>
                    <th>Keterangan</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td><span class="badge bg-secondary">{{ $item->code }}</span></td>
                    <td>{{ $item->name }}</td>
                    <td>
                        <span class="badge bg-{{ $item->type === 'imunisasi' ? 'primary' : 'success' }}">
                            {{ ucfirst($item->type) }}
                        </span>
                    </td>
                    <td>{{ $item->description ?? '-' }}</td>
                    <td>
                        <a href="{{ route('master-tindakan.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('master-tindakan.destroy', $item) }}" method="POST" class="d-inline form-delete">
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
