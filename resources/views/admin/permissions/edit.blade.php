@extends('layouts.admin')

@section('content')

    <div class="container">

        <h2>Edit Permission</h2>

        <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary mb-3">
            Back
        </a>

        @if ($errors->any())
            <div class="alert alert-danger">

                <strong>Whoops!</strong> Ada kesalahan input.

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <form action="{{ route('admin.permissions.update', $permission->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">Permission Name</label>

                <input type="text" name="name" value="{{ $permission->name }}" class="form-control">

            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

        </form>

    </div>

@endsection
