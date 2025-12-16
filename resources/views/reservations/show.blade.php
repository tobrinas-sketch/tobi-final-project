@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Reservation #{{ $reservation->reservation_id }}</h1>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Reservation ID:</div>
                <div class="col-md-9">{{ $reservation->reservation_id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">User:</div>
                <div class="col-md-9">
                    <a href="{{ route('users.show', $reservation->user->id) }}">{{ $reservation->user->name }}</a>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Parking Slot:</div>
                <div class="col-md-9">{{ $reservation->parkingSlot->location }} ({{ $reservation->parkingSlot->type }})</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Start Time:</div>
                <div class="col-md-9">{{ $reservation->start_time->format('Y-m-d H:i:s') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">End Time:</div>
                <div class="col-md-9">{{ $reservation->end_time->format('Y-m-d H:i:s') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Status:</div>
                <div class="col-md-9">
                    <span class="badge bg-info">{{ ucfirst($reservation->status) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div>
        <a href="{{ route('reservations.edit', $reservation->reservation_id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Back</a>
        <form action="{{ route('reservations.destroy', $reservation->reservation_id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
</div>
@endsection
