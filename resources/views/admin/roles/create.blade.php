@extends('layouts.admin')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/create-role.css') }}">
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

                <div class="mb-3">
                    <label>Role Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter role name"
                        value="{{ old('name') }}">
                </div>

                <div class="btn-group-form">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>

@endsection
