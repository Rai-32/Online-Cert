@extends('layout')

@section('content')

{{-- Dashboard cards --}}
<div class="row mb-4">
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Total</h6>
                <h2>{{ $total }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Completed</h6>
                <h2 class="text-success">{{ $completed }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">In Progress</h6>
                <h2 class="text-primary">{{ $inProgress }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="text-muted">Expiring in 30 days</h6>
                <h2 class="text-danger">{{ $expiringSoon }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>My Certifications</span>
        <a href="/certifications/create" class="btn btn-primary btn-sm">+ Add</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Issuer</th>
                    <th>Status</th>
                    <th>Obtained</th>
                    <th>Expires</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($certifications as $cert)
                    <tr>
                        <td>{{ $cert->name }}</td>
                        <td>{{ $cert->issuer }}</td>
                        <td>
                            @if ($cert->status == 'Completed')
                                <span class="badge bg-success">Completed</span>
                            @elseif ($cert->status == 'In Progress')
                                <span class="badge bg-primary">In Progress</span>
                            @else
                                <span class="badge bg-secondary">Planned</span>
                            @endif
                        </td>
                        <td>{{ $cert->date_obtained ? $cert->date_obtained->format('M d, Y') : '-' }}</td>
                        <td>
                            @if ($cert->expiry_date)
                                {{ $cert->expiry_date->format('M d, Y') }}

                                @if ($cert->expiry_date->isPast())
                                    <span class="badge bg-danger">Expired</span>
                                @elseif ($cert->expiry_date->lte(now()->addDays(30)))
                                    <span class="badge bg-warning text-dark">Expiring soon</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <a href="/certifications/{{ $cert->id }}/edit" class="btn btn-sm btn-warning">Edit</a>

                            <form action="/certifications/{{ $cert->id }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this certification?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No certifications yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection