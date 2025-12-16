@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $administrator->name }}</h1>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Administrator ID:</div>
                <div class="col-md-9">{{ $administrator->admin_id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">User:</div>
                <div class="col-md-9">
                    <a href="{{ route('users.show', $administrator->user->user_id) }}">{{ $administrator->user->name }}</a>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Name:</div>
                <div class="col-md-9">{{ $administrator->name }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Role:</div>
                <div class="col-md-9">{{ $administrator->role }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Contact Info:</div>
                <div class="col-md-9">{{ $administrator->contact_info }}</div>
            </div>
        </div>
    </div>

    <div>
        <a href="{{ route('administrators.edit', $administrator->admin_id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('administrators.index') }}" class="btn btn-secondary">Back</a>
        <form action="{{ route('administrators.destroy', $administrator->admin_id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
</div>
@endsection
