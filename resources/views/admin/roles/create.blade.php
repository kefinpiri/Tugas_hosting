@extends('layouts.admin')

@section('content')

    <div class="container">

        <h2>Create Role</h2>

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

        <form action="{{ route('admin.roles.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">Role Name</label>

                <input type="text" name="name" class="form-control" placeholder="Enter role name">

            </div>

            <button type="submit" class="btn btn-primary">
                Save
            </button>

        </form>

    </div>

@endsection
