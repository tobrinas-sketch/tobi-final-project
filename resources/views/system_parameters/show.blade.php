@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $parameter->name }}</h1>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Parameter ID:</div>
                <div class="col-md-9">{{ $parameter->parameter_id }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Name:</div>
                <div class="col-md-9">{{ $parameter->name }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Value:</div>
                <div class="col-md-9">
                    <pre>{{ $parameter->value }}</pre>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-3 font-weight-bold">Administrator:</div>
                <div class="col-md-9">
                    <a href="{{ route('administrators.show', $parameter->administrator->admin_id) }}">{{ $parameter->administrator->name }}</a>
                </div>
            </div>
        </div>
    </div>

    <div>
        <a href="{{ route('system_parameters.edit', $parameter->parameter_id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('system_parameters.index') }}" class="btn btn-secondary">Back</a>
        <form action="{{ route('system_parameters.destroy', $parameter->parameter_id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
</div>
@endsection
