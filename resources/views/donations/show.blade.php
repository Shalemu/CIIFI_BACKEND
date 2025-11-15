@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Donation Details</h1>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $donation->name }}</p>
            <p><strong>Amount:</strong> {{ number_format($donation->amount, 2) }}</p>
            <p><strong>Payment Method:</strong> {{ $donation->payment_method }}</p>
            <p><strong>Message:</strong> {{ $donation->message ?? '-' }}</p>
            <p><strong>Created At:</strong> {{ $donation->created_at->format('d M Y, H:i') }}</p>
        </div>
    </div>

    <a href="{{ route('donations.index') }}" class="btn btn-secondary">Back to Donations</a>
    <a href="{{ route('donations.edit', $donation) }}" class="btn btn-warning">Edit Donation</a>
</div>
@endsection
