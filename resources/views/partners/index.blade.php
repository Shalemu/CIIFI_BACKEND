@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Partners</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>All Partners</span>
            <a href="{{ route('partners.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> Add Partner
            </a>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Organization</th>
                        <th>Contact / Email</th>
                        <th>Short Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($partners as $partner)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($partner->image)
                                    <img src="{{ asset('storage/' . $partner->image) }}" 
                                         class="rounded" style="width:50px; height:50px; object-fit:cover;">
                                @else
                                    <em>No image</em>
                                @endif
                            </td>
                            <td>{{ $partner->organization_name }}</td>
                            <td>{{ $partner->contact_or_email }}</td>
                            <td>{{ Str::limit($partner->short_description, 60) }}</td>
                            <td class="text-center">
                                <a href="{{ route('partners.edit', $partner) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('partners.destroy', $partner) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this partner?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No partners found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
