@extends('layouts.admin')

@push('styles')
    <style>
        .card-header-custom {
            background-color: #007bff;
            padding: 12px 20px;
            border-radius: 6px 6px 0 0;
        }

        .card-header-custom h5 {
            color: #fff;
            margin: 0;
            font-size: 16px;
        }

        .table thead tr {
            background-color: #343a40;
            color: #fff;
        }

        .table thead th {
            font-size: 13px;
            font-weight: 600;
            padding: 10px 14px;
            border: none;
        }

        .table tbody tr {
            font-size: 13px;
        }

        .table tbody tr:hover {
            background-color: #f1f3f5;
        }

        .table tbody td {
            padding: 9px 14px;
            vertical-align: middle;
        }

        .badge-role {
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .btn-sm {
            font-size: 12px;
            padding: 4px 12px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-3">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Data User</h4>
            <a href="{{ route('admin.user.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah User
            </a>
        </div>

        {{-- Alert --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Card Tabel --}}
        <div class="card shadow-sm">
            <div class="card-header-custom">
                <h5><i class="bi bi-people me-2"></i>Daftar User</h5>
            </div>

            <div class="card-body p-0">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama</th>
                            <th width="35%">Email</th>
                            <th width="15%">Role</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>
                                    @forelse($u->roles as $role)
                                        <span class="badge bg-success badge-role">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="badge bg-secondary badge-role">-</span>
                                    @endforelse
                                </td>
                                <td style="white-space: nowrap;">
                                    <a href="{{ route('admin.user.edit', $u->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.user.destroy', $u->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus user ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Belum ada data user
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
