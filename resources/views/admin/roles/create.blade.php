@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/create-role.css') }}">
    <style>
        .permission-group {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            background-color: #f8f9fa;
        }

        .permission-group-title {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 10px;
            color: #343a40;
            text-transform: capitalize;
        }

        .form-check {
            margin-bottom: 5px;
        }

        .form-check-label {
            font-size: 13px;
        }
    </style>
@endpush

@section('content')

    <div class="container">
        <div class="form-wrapper">
            <h4>Create Role</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.roles.store') }}" method="POST">
                @csrf

                {{-- Role Name --}}
                <div class="mb-3">
                    <label>Role Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter role name"
                        value="{{ old('name') }}">
                </div>

                {{-- Permissions --}}
                <div class="mb-3">
                    <label class="fw-bold mb-2">Permissions</label>

                    @forelse ($permissions->groupBy(fn($p) => explode('.', $p->name)[0]) as $group => $groupPermissions)
                        <div class="permission-group">
                            <div class="permission-group-title">
                                <i class="bi bi-folder me-1"></i> {{ ucfirst($group) }}
                            </div>
                            <div class="row">
                                @foreach ($groupPermissions as $permission)
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]"
                                                value="{{ $permission->id }}" id="perm_{{ $permission->id }}"
                                                {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning">
                            Belum ada permission. <a href="{{ route('admin.permissions.create') }}">Buat permission
                                dulu</a>
                        </div>
                    @endforelse
                </div>

                <div class="btn-group-form">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>

@endsection
