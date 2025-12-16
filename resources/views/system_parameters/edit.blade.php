@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-pencil"></i> Edit System Parameter</h1>
            <p class="text-muted">Modify system configuration settings</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('system-parameters.update', $parameter->parameter_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Parameter Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $parameter->name }}" disabled>
                            <small class="text-muted">Parameter name cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label for="value" class="form-label">Parameter Value</label>
                            <input type="text" class="form-control @error('value') is-invalid @enderror" id="value" name="value" value="{{ old('value', $parameter->value) }}" required>
                            @error('value')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('system-parameters.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Parameter
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Parameter Details</h5>
                </div>
                <div class="card-body small">
                    <p><strong>Name:</strong><br>{{ $parameter->name }}</p>
                    <hr>
                    <p><strong>Current Value:</strong><br><code>{{ $parameter->value }}</code></p>
                    <hr>
                    <p><strong>Created:</strong><br>{{ $parameter->created_at->format('M d, Y H:i') }}</p>
                    <hr>
                    <p><strong>Last Updated:</strong><br>{{ $parameter->updated_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
