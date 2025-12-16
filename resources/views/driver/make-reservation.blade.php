@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1><i class="bi bi-calendar-plus"></i> Make a Reservation</h1>
            <p class="text-muted">Reserve a parking slot for your vehicle</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Reservation Details</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('driver.store-reservation') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="start_time" class="form-label">Start Date & Time</label>
                            <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="end_time" class="form-label">End Date & Time</label>
                            <input type="datetime-local" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                            @error('end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">End time must be after start time</small>
                        </div>

                        <div class="mb-3">
                            <label for="slot_id" class="form-label">Select Parking Slot</label>
                            <select class="form-select @error('slot_id') is-invalid @enderror" id="slot_id" name="slot_id" required>
                                <option value="">-- Choose a parking slot --</option>
                                @foreach($slots as $slot)
                                    <option value="{{ $slot->slot_id }}" {{ old('slot_id') == $slot->slot_id ? 'selected' : '' }}>
                                        {{ $slot->location }} ({{ $slot->type }}) - Capacity: {{ $slot->capacity }}
                                    </option>
                                @endforeach
                            </select>
                            @error('slot_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('driver.dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Confirm Reservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Available Parking Slots</h5>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    @forelse($slots as $slot)
                        <div class="mb-3 p-2 border rounded">
                            <p class="mb-1"><strong>{{ $slot->location }}</strong></p>
                            <p class="mb-1">
                                <small>Type: <span class="badge bg-info">{{ $slot->type }}</span></small>
                            </p>
                            <p class="mb-1">
                                <small>Capacity: {{ $slot->capacity }} spaces</small>
                            </p>
                            <p class="mb-0">
                                <small class="text-{{ $slot->status === 'available' ? 'success' : 'danger' }}">
                                    <i class="bi bi-{{ $slot->status === 'available' ? 'check-circle' : 'x-circle' }}"></i>
                                    {{ ucfirst($slot->status) }}
                                </small>
                            </p>
                        </div>
                    @empty
                        <p class="text-center text-muted">No available parking slots</p>
                    @endforelse
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Important Notes</h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>You can cancel your reservation before the start time</li>
                        <li>Ensure your selected time doesn't overlap with another reservation</li>
                        <li>Double-check the parking slot location and type</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Set minimum datetime to now
    document.getElementById('start_time').min = new Date().toISOString().slice(0, 16);
    
    document.getElementById('start_time').addEventListener('change', function() {
        const startTime = new Date(this.value);
        startTime.setHours(startTime.getHours() + 1); // Default end time is 1 hour after start
        document.getElementById('end_time').min = this.value;
        if (!document.getElementById('end_time').value) {
            document.getElementById('end_time').value = startTime.toISOString().slice(0, 16);
        }
    });
</script>
@endsection
