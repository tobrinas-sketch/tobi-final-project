@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Parking Slots</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('parking_slots.create') }}" class="btn btn-primary">Add New Parking Slot</a>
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
                        <th>Location</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($slots as $slot)
                        <tr>
                            <td>{{ $slot->slot_id }}</td>
                            <td>{{ $slot->location }}</td>
                            <td>{{ $slot->type }}</td>
                            <td>{{ $slot->capacity }}</td>
                            <td>
                                <span class="badge bg-{{ $slot->status === 'available' ? 'success' : ($slot->status === 'maintenance' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($slot->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('parking_slots.show', $slot->slot_id) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('parking_slots.edit', $slot->slot_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('parking_slots.destroy', $slot->slot_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">No parking slots found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
