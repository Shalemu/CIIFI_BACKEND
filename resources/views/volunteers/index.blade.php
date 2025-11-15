@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 1200px;">
    {{-- Header + Add Volunteer --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mt-4 mb-3">
        <h3 class="mb-2">Volunteers</h3>
        <a href="{{ route('volunteers.create') }}" class="btn btn-primary mb-2">
            <i class="bi bi-plus"></i> Add Volunteer
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Volunteers Table --}}
    <div class="card shadow-sm">
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($volunteers as $volunteer)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $volunteer->name }}</td>
                            <td>{{ $volunteer->email }}</td>
                            <td>{{ $volunteer->phone_number ?? '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($volunteer->description, 50) }}</td>
                            <td class="text-center d-flex justify-content-center gap-2">
                                <a href="{{ route('volunteers.edit', $volunteer) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('volunteers.destroy', $volunteer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this volunteer?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No volunteers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
