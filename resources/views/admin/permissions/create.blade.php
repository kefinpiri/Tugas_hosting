@extends('layouts.admin')

@section('content')

    <div class="container">

        <h2>Create Permission</h2>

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

        <form action="{{ route('admin.permissions.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Permission Name</label>

                <input type="text" name="name" class="form-control" placeholder="example: create-post">

            </div>

            <button type="submit" class="btn btn-primary">
                Save
            </button>

        </form>

    </div>

@endsection
