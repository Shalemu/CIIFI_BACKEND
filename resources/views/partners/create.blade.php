@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px;">
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Add Partner</h5>
            <a href="{{ route('partners.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card-body">
            <form action="{{ route('partners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Organization Name --}}
                <div class="mb-3">
                    <label class="form-label">Organization Name</label>
                    <input type="text" name="organization_name" value="{{ old('organization_name') }}"
                           class="form-control @error('organization_name') is-invalid @enderror" required>
                    @error('organization_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Contact / Email --}}
                <div class="mb-3">
                    <label class="form-label">Contact / Email</label>
                    <input type="text" name="contact_or_email" value="{{ old('contact_or_email') }}"
                           class="form-control @error('contact_or_email') is-invalid @enderror" required>
                    @error('contact_or_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Short Description --}}
                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" rows="3"
                              class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description') }}</textarea>
                    @error('short_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Logo / Image</label>
                    <input type="file" name="image" accept="image/*"
                           class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('partners.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
