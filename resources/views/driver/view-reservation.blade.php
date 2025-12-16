@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-eye"></i> Reservation Details</h1>
            <a href="{{ route('driver.my-reservations') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Reservation Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Reservation ID:</strong></p>
                            <p>{{ $reservation->reservation_id }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Status:</strong></p>
                            <p>
                                <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'cancelled' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($reservation->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <h6>Parking Slot Details</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Location:</strong></p>
                            <p>{{ $reservation->parkingSlot->location }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Type:</strong></p>
                            <p>{{ $reservation->parkingSlot->type }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Capacity:</strong></p>
                            <p>{{ $reservation->parkingSlot->capacity }} spaces</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Slot Status:</strong></p>
                            <p>
                                <span class="badge bg-{{ $reservation->parkingSlot->status === 'available' ? 'success' : 'danger' }}">
                                    {{ ucfirst($reservation->parkingSlot->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <h6>Reservation Time</h6>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Start Time:</strong></p>
                            <p>{{ $reservation->start_time->format('M d, Y - H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>End Time:</strong></p>
                            <p>{{ $reservation->end_time->format('M d, Y - H:i') }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Duration:</strong></p>
                            <p>{{ $reservation->start_time->diffInHours($reservation->end_time) }} hours</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Created At:</strong></p>
                            <p>{{ $reservation->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($reservation->status === 'cancelled' && $reservation->cancellation_reason)
                        <hr>
                        <h6>Cancellation Reason</h6>
                        <p>{{ $reservation->cancellation_reason }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    @if($reservation->canBeUpdated())
                        <button class="btn btn-warning w-100 mb-2" disabled>
                            <i class="bi bi-pencil"></i> Edit (Coming Soon)
                        </button>
                    @endif

                    @if($reservation->canBeCancelled())
                        <button class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="bi bi-x-circle"></i> Cancel Reservation
                        </button>
                    @else
                        <button class="btn btn-danger w-100" disabled>
                            <i class="bi bi-lock"></i> Can't Cancel Now
                        </button>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Status Info</h5>
                </div>
                <div class="card-body">
                    @if($reservation->isUpcoming())
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i> This reservation is upcoming
                        </div>
                    @elseif($reservation->isActive())
                        <div class="alert alert-success mb-0">
                            <i class="bi bi-check-circle"></i> This reservation is currently active
                        </div>
                    @elseif($reservation->isPast())
                        <div class="alert alert-secondary mb-0">
                            <i class="bi bi-calendar-check"></i> This reservation has ended
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelModalLabel">Cancel Reservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('driver.cancel-reservation', $reservation->reservation_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Are you sure you want to cancel this reservation?</p>
                    <div class="mb-3">
                        <label for="cancellation_reason" class="form-label">Cancellation Reason (Optional)</label>
                        <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="3" placeholder="Please tell us why you are cancelling..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Cancel Reservation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
