@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Donation</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('donations.update', $donation) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Your Name" required value="{{ old('name', $donation->name) }}">
        </div>
        <div class="mb-3">
            <input type="number" name="amount" class="form-control" placeholder="Amount" required value="{{ old('amount', $donation->amount) }}" step="0.01">
        </div>
        <div class="mb-3">
            <select name="payment_method" class="form-control" required>
                <option value="">Select Payment Method</option>
                <option value="Cash" {{ old('payment_method', $donation->payment_method)=='Cash' ? 'selected' : '' }}>Cash</option>
                <option value="Bank Transfer" {{ old('payment_method', $donation->payment_method)=='Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                <option value="Mobile Money" {{ old('payment_method', $donation->payment_method)=='Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
            </select>
        </div>
        <div class="mb-3">
            <textarea name="message" class="form-control" placeholder="Message (optional)">{{ old('message', $donation->message) }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
