@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-plus-circle"></i> Add System Parameter</h1>
            <p class="text-muted">Create a new system configuration parameter</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('system-parameters.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Parameter Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="e.g., max_reservation_duration" required>
                            <small class="form-text text-muted">Use lowercase with underscores (e.g., max_reservation_duration)</small>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="value" class="form-label">Parameter Value</label>
                            <input type="text" class="form-control @error('value') is-invalid @enderror" id="value" name="value" value="{{ old('value') }}" placeholder="e.g., 24" required>
                            <small class="form-text text-muted">Enter the configuration value (can be a number, text, or JSON)</small>
                            @error('value')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('system-parameters.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Create Parameter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Common Parameters</h5>
                </div>
                <div class="card-body small">
                    <p><strong>max_reservation_duration</strong><br>Value: 24 (hours)</p>
                    <hr>
                    <p><strong>min_reservation_advance</strong><br>Value: 1 (hours)</p>
                    <hr>
                    <p><strong>cancellation_window</strong><br>Value: 2 (hours)</p>
                    <hr>
                    <p><strong>slot_occupancy_limit</strong><br>Value: 1</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

    </div>
</div>
@endsection
