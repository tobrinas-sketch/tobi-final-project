@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1><i class="bi bi-gear"></i> System Parameters Management</h1>
            <p class="text-muted">Configure system-wide settings and limits</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('system-parameters.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add Parameter
            </a>
        </div>
    </div>

    @if($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($message = Session::get('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">System Configuration</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Parameter Name</th>
                        <th>Current Value</th>
                        <th>Description</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($parameters as $parameter)
                        <tr>
                            <td>
                                <strong>{{ $parameter->name }}</strong>
                            </td>
                            <td>
                                <code>{{ $parameter->value }}</code>
                            </td>
                            <td>
                                <small class="text-muted">
                                    @switch($parameter->name)
                                        @case('max_reservation_duration')
                                            Maximum duration allowed for a single reservation (hours)
                                            @break
                                        @case('slot_occupancy_limit')
                                            Maximum occupancy limit per slot
                                            @break
                                        @case('min_reservation_advance')
                                            Minimum hours in advance to make a reservation
                                            @break
                                        @case('cancellation_window')
                                            Hours before start time to allow cancellation
                                            @break
                                        @default
                                            System parameter
                                    @endswitch
                                </small>
                            </td>
                            <td>
                                <small>{{ $parameter->updated_at->format('M d, Y H:i') }}</small>
                            </td>
                            <td>
                                <a href="{{ route('system-parameters.edit', $parameter->parameter_id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('system-parameters.destroy', $parameter->parameter_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this parameter?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <p class="text-muted mb-0">No system parameters configured yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Common Parameters</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6>Reservation Limits</h6>
                            <ul class="list-unstyled small">
                                <li><strong>max_reservation_duration:</strong> Maximum hours for a single booking</li>
                                <li><strong>min_reservation_advance:</strong> Hours required before making a reservation</li>
                                <li><strong>cancellation_window:</strong> Hours before start time to cancel</li>
                            </ul>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6>Parking Management</h6>
                            <ul class="list-unstyled small">
                                <li><strong>slot_occupancy_limit:</strong> Maximum vehicles per slot</li>
                                <li><strong>peak_hours:</strong> Times with increased restrictions</li>
                                <li><strong>maintenance_window:</strong> Hours for slot maintenance</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

                        <tr>
                            <td colspan="5" class="text-center py-4">No system parameters found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
