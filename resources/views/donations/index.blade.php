@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Donations</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>All Donations</span>
            <a href="{{ route('donations.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> Add Donation
            </a>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Message</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $donation)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $donation->name }}</td>
                            <td>{{ number_format($donation->amount, 2) }}</td>
                            <td>{{ $donation->payment_method }}</td>
                            <td>{{ Str::limit($donation->message, 50) ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('donations.show', $donation) }}" class="btn btn-info btn-sm">View</a>
                                <a href="{{ route('donations.edit', $donation) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('donations.destroy', $donation) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this donation?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No donations found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
