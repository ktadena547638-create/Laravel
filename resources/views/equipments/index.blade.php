@extends('layouts.layout')

@section('title', 'Equipment List')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Equipment List</h1>
        <p class="text-muted mb-0">Track rental status and daily rates in one place.</p>
    </div>
    <a href="{{ route('equipments.create') }}" class="btn btn-primary">Create New</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Equipment Inventory</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Serial Number</th>
                        <th>Status</th>
                        <th>Daily Rate</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($equipments as $equipment)
                        <tr>
                            <td class="fw-medium">{{ $equipment->name }}</td>
                            <td>{{ $equipment->serial_number }}</td>
                            <td>
                                @php
                                    $badgeClass = match($equipment->status) {
                                        'Available' => 'success',
                                        'Rented' => 'warning text-dark',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">{{ $equipment->status }}</span>
                            </td>
                            <td>${{ number_format((float) $equipment->daily_rate, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('equipments.edit', $equipment) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $equipment->id }}">
                                    Delete
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="deleteModal{{ $equipment->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $equipment->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel{{ $equipment->id }}">Delete Equipment</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete <strong>{{ $equipment->name }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <form action="{{ route('equipments.destroy', $equipment) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No equipment found. Create your first record.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $equipments->links() }}
</div>
@endsection
