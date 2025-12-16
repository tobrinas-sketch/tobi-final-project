@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-building"></i> Parking Administrator Dashboard</h1>
            <p class="text-muted">Manage parking slots and view reservations</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="dashboard-card">
                <h3>{{ $totalSlots }}</h3>
                <p>Total Parking Slots</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <h3>{{ $availableSlots }}</h3>
                <p>Available Slots</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <h3>{{ $occupiedSlots }}</h3>
                <p>Occupied Slots</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                <h3>{{ $maintenanceSlots }}</h3>
                <p>Maintenance Slots</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Active Reservations</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Slot Location</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->user->name }}</td>
                                    <td>{{ $reservation->parkingSlot->location }}</td>
                                    <td>{{ $reservation->start_time->format('M d, Y H:i') }}</td>
                                    <td>{{ $reservation->end_time->format('M d, Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : 'warning' }}">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3">No active reservations</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Parking Slots Status</h5>
                </div>
                <div class="card-body">
                    @foreach($slots->take(5) as $slot)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="fw-bold">{{ $slot->location }}</small>
                                <span class="badge bg-{{ $slot->status === 'available' ? 'success' : ($slot->status === 'maintenance' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($slot->status) }}
                                </span>
                            </div>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-{{ $slot->status === 'available' ? 'success' : ($slot->status === 'maintenance' ? 'warning' : 'danger') }}" 
                                     style="width: {{ ($slot->current_occupancy / $slot->capacity) * 100 }}%">
                                    {{ $slot->current_occupancy }}/{{ $slot->capacity }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('parking_slots.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-square"></i> Add New Parking Slot
                    </a>
                    <a href="{{ route('parking_slots.index') }}" class="btn btn-info">
                        <i class="bi bi-list"></i> Manage Parking Slots
                    </a>
                    <a href="{{ route('parking-admin.reservations') }}" class="btn btn-success">
                        <i class="bi bi-calendar-check"></i> View All Reservations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
