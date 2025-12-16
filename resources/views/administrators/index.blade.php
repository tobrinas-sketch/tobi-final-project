@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Administrators</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('administrators.create') }}" class="btn btn-primary">Add New Administrator</a>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Contact Info</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($administrators as $admin)
                        <tr>
                            <td>{{ $admin->admin_id }}</td>
                            <td>{{ $admin->user->name ?? 'N/A' }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->role }}</td>
                            <td>{{ $admin->contact_info }}</td>
                            <td>
                                <a href="{{ route('administrators.show', $admin->admin_id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('administrators.edit', $admin->admin_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('administrators.destroy', $admin->admin_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No administrators found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
