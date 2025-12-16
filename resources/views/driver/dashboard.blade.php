@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-person-badge"></i> Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-muted">Manage your parking reservations</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="dashboard-card">
                <h3>{{ $totalReservations }}</h3>
                <p>Total Reservations</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <h3>{{ $upcomingReservations->count() }}</h3>
                <p>Upcoming Reservations</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <h3>{{ $activeReservations->count() }}</h3>
                <p>Active Now</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <h3>{{ $cancelledReservations }}</h3>
                <p>Cancelled</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Your Upcoming Reservations</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Parking Slot</th>
                                <th>Location</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upcomingReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->parkingSlot->location }}</td>
                                    <td>{{ $reservation->parkingSlot->type }}</td>
                                    <td>{{ $reservation->start_time->format('M d, Y H:i') }}</td>
                                    <td>{{ $reservation->end_time->format('M d, Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-success">{{ ucfirst($reservation->status) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('driver.view-reservation', $reservation->reservation_id) }}" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <p class="mb-0">No upcoming reservations</p>
                                        <small class="text-muted">Make your first reservation now!</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($activeReservations->count() > 0)
                <div class="card bg-light border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-check-circle"></i> Active Reservation</h5>
                    </div>
                    <div class="card-body">
                        @foreach($activeReservations as $reservation)
                            <p class="mb-1"><strong>Location:</strong></p>
                            <p class="mb-3">{{ $reservation->parkingSlot->location }}</p>
                            
                            <p class="mb-1"><strong>Time:</strong></p>
                            <p class="mb-3">
                                {{ $reservation->start_time->format('H:i') }} - {{ $reservation->end_time->format('H:i') }}
                            </p>

                            <p class="mb-1"><strong>Remaining Time:</strong></p>
                            <p class="mb-3">
                                @php
                                    $remaining = $reservation->end_time->diffInMinutes(now());
                                    if ($remaining > 60) {
                                        echo ceil($remaining / 60) . ' hours';
                                    } else {
                                        echo $remaining . ' minutes';
                                    }
                                @endphp
                            </p>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> No Active Reservation</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">You don't have any active reservation at the moment.</p>
                    </div>
                </div>
            @endif

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('driver.make-reservation') }}" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-plus-circle"></i> Make Reservation
                    </a>
                    <a href="{{ route('driver.my-reservations') }}" class="btn btn-info w-100">
                        <i class="bi bi-calendar-check"></i> View All Reservations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
