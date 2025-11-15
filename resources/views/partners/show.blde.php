@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 900px;">
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Partner Details</h5>
            <a href="{{ route('partners.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="card-body">
            {{-- Partner Name --}}
            <h4 class="mb-3">{{ $partner->organization_name }}</h4>

            {{-- Partner Image --}}
            @if ($partner->image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $partner->image) }}" 
                         alt="Partner Logo" 
                         class="img-thumbnail"
                         style="width:120px; height:120px; object-fit:cover;">
                </div>
            @endif

            {{-- Partner Contact --}}
            <p class="mb-2">
                <strong>Contact / Email:</strong> 
                <span class="text-muted">{{ $partner->contact_or_email }}</span>
            </p>

            {{-- Partner Description --}}
            <p class="mb-2">
                <strong>Description:</strong><br>
                <span class="text-muted">{{ $partner->short_description }}</span>
            </p>

            {{-- Actions --}}
            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('partners.edit', $partner) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this partner?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
