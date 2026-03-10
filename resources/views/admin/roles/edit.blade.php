@extends('layouts.admin')

@section('content')

    <div class="container">

        <h2>Edit Role</h2>

        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary mb-3">
            Back
        </a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> Ada kesalahan input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Role Name</label>

                <input type="text" name="name" value="{{ $role->name }}" class="form-control">

            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

        </form>

    </div>

@endsection
