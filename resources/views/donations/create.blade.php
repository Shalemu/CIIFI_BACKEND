@extends('layouts.app')

@section('content')
<div class="container py-5 position-relative">

    <!-- Floating Back Arrow -->
    <a href="{{ route('donations.index') }}" class="btn btn-light shadow position-absolute top-0 start-0 m-3">
        <i class="bi bi-arrow-left"></i>
    </a>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <!-- Header -->
            <div class="text-center mb-4">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:80px; height:80px; font-size:2rem;">
                    <i class="bi bi-heart-fill"></i>
                </div>
                <h2 class="mt-3 fw-bold">Support Our Cause</h2>
                <p class="text-muted">Your donation helps us make a difference.</p>
            </div>

            <!-- Form Card -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('donations.store') }}" method="POST">
                        @csrf

                        <!-- Name & Amount -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control form-control-lg rounded-2 shadow-sm" placeholder="Your Name" required value="{{ old('name') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="number" name="amount" class="form-control form-control-lg rounded-2 shadow-sm" placeholder="Amount" required step="0.01" value="{{ old('amount') }}">
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <select name="payment_method" class="form-select form-select-lg rounded-2 shadow-sm" required>
                                <option value="">Select Payment Method</option>
                                <option value="Cash" {{ old('payment_method')=='Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Bank Transfer" {{ old('payment_method')=='Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="Mobile Money" {{ old('payment_method')=='Mobile Money' ? 'selected' : '' }}>Mobile Money</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div class="mb-4">
                            <textarea name="message" class="form-control form-control-lg rounded-2 shadow-sm" rows="4" placeholder="Message (optional)">{{ old('message') }}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-gradient btn-lg fw-bold text-white rounded-2 py-2" style="background: linear-gradient(90deg, #28a745, #218838); transition: all 0.3s;">
                                Donate Now
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Optional hover effect for button -->
<style>
    .btn-gradient:hover {
        filter: brightness(1.1);
        transform: translateY(-2px);
    }
</style>
@endsection
