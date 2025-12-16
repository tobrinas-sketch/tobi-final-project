@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $user->name }}</h1>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">User ID:</div>
                <div class="col-md-9">{{ $user->id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Name:</div>
                <div class="col-md-9">{{ $user->name }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Contact Info:</div>
                <div class="col-md-9">{{ $user->contact_info }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Account Status:</div>
                <div class="col-md-9">
                    <span class="badge bg-{{ $user->account_status === 'active' ? 'success' : ($user->account_status === 'suspended' ? 'danger' : 'warning') }}">
                        {{ ucfirst($user->account_status) }}
                    </span>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Created At:</div>
                <div class="col-md-9">{{ $user->created_at->format('Y-m-d H:i:s') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Updated At:</div>
                <div class="col-md-9">{{ $user->updated_at->format('Y-m-d H:i:s') }}</div>
            </div>
        </div>
    </div>

    @if($user->reservations->count() > 0)
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Reservations</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Reservation ID</th>
                            <th>Parking Slot</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->reservations as $reservation)
                            <tr>
                                <td>{{ $reservation->reservation_id }}</td>
                                <td>{{ $reservation->parkingSlot->location ?? 'N/A' }}</td>
                                <td>{{ $reservation->start_time->format('Y-m-d H:i') }}</td>
                                <td>{{ $reservation->end_time->format('Y-m-d H:i') }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($reservation->status) }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
</div>
@endsection
