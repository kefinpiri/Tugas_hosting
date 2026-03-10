@extends('layouts.admin')

@section('content')
    <div class="container">
        <h2>Role Management</h2>

        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary mb-3">
            Add Role
        </a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Role Name</th>
                    <th width="200px">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($roles as $key => $role)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $role->name }}</td>

                        <td>
                            <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                style="display:inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete role?')">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="3" class="text-center">No roles found</td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>
@endsection
