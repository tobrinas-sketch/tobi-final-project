@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-speedometer2"></i> System Administrator Dashboard</h1>
            <p class="text-muted">Manage all system operations, users, and reservations</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="dashboard-card">
                <h3>{{ $totalUsers }}</h3>
                <p>Total Users</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <h3>{{ $totalSlots }}</h3>
                <p>Parking Slots</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <h3>{{ $totalReservations }}</h3>
                <p>Total Reservations</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="dashboard-card">
                <h3>{{ $activeReservations }}</h3>
                <p>Active Reservations</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Users</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentUsers as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $user->account_status === 'active' ? 'success' : 'danger' }}">
                                            {{ ucfirst($user->account_status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Reservations</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Slot</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->user->name }}</td>
                                    <td>{{ $reservation->parkingSlot->location }}</td>
                                    <td>{{ $reservation->start_time->format('M d, Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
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
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('users.create') }}" class="btn btn-primary w-100">
                                <i class="bi bi-person-plus"></i> Add New User
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('parking_slots.create') }}" class="btn btn-success w-100">
                                <i class="bi bi-plus-square"></i> Add Parking Slot
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('reservations.index') }}" class="btn btn-info w-100">
                                <i class="bi bi-calendar-check"></i> View Reservations
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('users.index') }}" class="btn btn-secondary w-100">
                                <i class="bi bi-people"></i> Manage Users
                            </a>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('administrators.index') }}" class="btn btn-warning w-100">
                                <i class="bi bi-shield-check"></i> Manage Administrators
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('system-parameters.index') }}" class="btn btn-danger w-100">
                                <i class="bi bi-gear"></i> System Parameters
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('parking_slots.index') }}" class="btn btn-dark w-100">
                                <i class="bi bi-layout-split"></i> View All Slots
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
