@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 700px; position: relative;">

    <!-- Floating Back Arrow -->
    <!-- <a href="{{ route('volunteers.index') }}" class="btn btn-light shadow position-absolute top-0 start-0 m-3">
        <i class="bi bi-arrow-left"></i>
    </a> -->

    <div class="card shadow-sm rounded-3 mt-4">
        <div class="card-header bg-primary text-white text-center py-2">
            <div class="d-flex flex-column align-items-center">
                <i class="bi bi-people-fill" style="font-size: 1.5rem;"></i>
                <h5 class="mb-0 mt-1 fw-bold">Add Volunteer</h5>
                <small class="text-light">Register a new volunteer</small>
            </div>
        </div>

        <div class="card-body p-3 p-md-4">

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('volunteers.store') }}" method="POST">
                @csrf

                <!-- Name & Email -->
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-2 @error('name') is-invalid @enderror" placeholder="Full Name" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-2 @error('email') is-invalid @enderror" placeholder="Email" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Phone Number -->
                <div class="mb-3">
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="form-control rounded-2 @error('phone_number') is-invalid @enderror" placeholder="Phone Number">
                    @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <textarea name="description" rows="3" class="form-control rounded-2 @error('description') is-invalid @enderror" placeholder="Description or Notes">{{ old('description') }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('volunteers.index') }}" class="btn btn-secondary rounded-2">Cancel</a>
                    <button type="submit" class="btn btn-success rounded-2">Save</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
