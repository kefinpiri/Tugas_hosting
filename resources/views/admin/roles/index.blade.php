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

        .btn-sm {
            font-size: 12px;
            padding: 4px 12px;
        }

        .badge {
            font-size: 11px;
            margin: 2px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid mt-3">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Role Management</h4>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Add Role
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
                <h5><i class="bi bi-person-badge me-2"></i>Daftar Role</h5>
            </div>

            <div class="card-body p-0">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="8%">No</th>
                            <th width="20%">Role Name</th>
                            <th width="52%">Permissions</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $role)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $role->name }}</td>
                                <td>
                                    @forelse ($role->permissions as $permission)
                                        <span class="badge bg-success">{{ $permission->name }}</span>
                                    @empty
                                        <span class="text-muted fst-italic">Tidak ada permission</span>
                                    @endforelse
                                </td>
                                <td style="white-space: nowrap;">
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus role ini?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Belum ada data role
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
