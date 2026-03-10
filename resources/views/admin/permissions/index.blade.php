@extends('layouts.admin')

@section('content')
    <div class="container">

        <h2>Permission Management</h2>

        <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary mb-3">
            Add Permission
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
                    <th>Permission Name</th>
                    <th width="200px">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($permissions as $key => $permission)
                    <tr>

                        <td>{{ $key + 1 }}</td>

                        <td>{{ $permission->name }}</td>

                        <td>

                            <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('admin.permissions.destroy', $permission->id) }}" method="POST"
                                style="display:inline">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete permission?')">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center">
                            tidak ada permission ditemukan
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
@endsection
