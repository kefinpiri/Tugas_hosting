@extends('layouts.admin')

@push('styles')
    <style>
        .form-control {
            background-color: #fff !important;
            border: 1px solid #ced4da !important;
            border-radius: 5px !important;
            padding: 6px 10px !important;
            font-size: 13px !important;
            height: auto !important;
        }

        .form-control:focus {
            border-color: #86b7fe !important;
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.15) !important;
        }

        .card {
            max-width: 450px;
        }

        .card-header h5 {
            font-size: 15px;
        }

        label.fw-bold {
            font-size: 13px;
        }

        .btn {
            font-size: 13px;
            padding: 5px 18px;
        }
    </style>
@endpush

@section('content')
    <div class="container mt-4">
        <div class="card" style="max-width: 450px;">

            <div class="card-header bg-warning text-white"> {{-- kuning untuk edit --}}
                <h5 class="mb-0">Edit User</h5>
            </div>

            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-2">
                        <label class="fw-bold">Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                            required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}"
                            required>
                    </div>

                    <div class="form-group mb-2">
                        <label class="fw-bold">
                            Password <small class="text-muted fw-normal">(opsional)</small>
                        </label>
                        <input type="password" name="password" class="form-control"
                            placeholder="Kosongkan jika tidak diubah">
                    </div>

                    <div class="form-group mb-3">
                        <label class="fw-bold">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning text-white">Update</button>
                        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </form>
            </div>

        </div>
    </div>
@endsection
