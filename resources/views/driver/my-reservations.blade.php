@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-list-check"></i> My Reservations</h1>
            <p class="text-muted">View your upcoming and past reservations</p>
        </div>
    </div>

    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab" aria-controls="upcoming" aria-selected="true">
                <i class="bi bi-calendar-event"></i> Upcoming ({{ $upcomingReservations->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="past-tab" data-bs-toggle="tab" data-bs-target="#past" type="button" role="tab" aria-controls="past" aria-selected="false">
                <i class="bi bi-calendar-check"></i> Past
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
            @forelse($upcomingReservations as $reservation)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="card-title">{{ $reservation->parkingSlot->location }}</h5>
                                <p class="card-text">
                                    <strong>Type:</strong> {{ $reservation->parkingSlot->type }}<br>
                                    <strong>Start Time:</strong> {{ $reservation->start_time->format('M d, Y H:i') }}<br>
                                    <strong>End Time:</strong> {{ $reservation->end_time->format('M d, Y H:i') }}<br>
                                    <strong>Status:</strong> 
                                    <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <a href="{{ route('driver.view-reservation', $reservation->reservation_id) }}" class="btn btn-sm btn-info mb-2">
                                    <i class="bi bi-eye"></i> View Details
                                </a>
                                @if($reservation->canBeCancelled())
                                    <form action="{{ route('driver.cancel-reservation', $reservation->reservation_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this reservation?')">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-danger" disabled>
                                        <i class="bi bi-lock"></i> Can't Cancel
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> You have no upcoming reservations.
                    <a href="{{ route('driver.make-reservation') }}" class="alert-link">Make a reservation now!</a>
                </div>
            @endforelse
        </div>

        <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Parking Slot</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Duration</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pastReservations as $reservation)
                            <tr>
                                <td>{{ $reservation->parkingSlot->location }}</td>
                                <td>{{ $reservation->parkingSlot->type }}</td>
                                <td>{{ $reservation->start_time->format('M d, Y') }}</td>
                                <td>{{ $reservation->start_time->format('H:i') }} - {{ $reservation->end_time->format('H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $reservation->status === 'cancelled' ? 'danger' : 'success' }}">
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No past reservations</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $pastReservations->links() }}
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
        <a href="{{ route('driver.make-reservation') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Make New Reservation
        </a>
    </div>
</div>
@endsection
