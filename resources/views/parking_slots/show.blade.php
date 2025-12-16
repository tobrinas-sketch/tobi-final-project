@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $slot->location }}</h1>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Slot ID:</div>
                <div class="col-md-9">{{ $slot->slot_id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Location:</div>
                <div class="col-md-9">{{ $slot->location }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Type:</div>
                <div class="col-md-9">{{ $slot->type }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Capacity:</div>
                <div class="col-md-9">{{ $slot->capacity }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Status:</div>
                <div class="col-md-9">
                    <span class="badge bg-{{ $slot->status === 'available' ? 'success' : ($slot->status === 'maintenance' ? 'warning' : 'danger') }}">
                        {{ ucfirst($slot->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div>
        <a href="{{ route('parking_slots.edit', $slot->slot_id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('parking_slots.index') }}" class="btn btn-secondary">Back</a>
        <form action="{{ route('parking_slots.destroy', $slot->slot_id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
</div>
@endsection
