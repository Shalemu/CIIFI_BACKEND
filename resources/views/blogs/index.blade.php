@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <!-- Header + Add Blog Button -->
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h3 class="mb-2">Blogs</h3>
        <a href="{{ route('blogs.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add Blog
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Blogs Grid -->
    <div class="row g-3">
        @forelse($blogs as $blog)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if($blog->featured_image)
                        <img src="{{ asset('storage/' . $blog->featured_image) }}" 
                             class="card-img-top" alt="Featured" style="height:180px; object-fit:cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-secondary text-white" 
                             style="height:180px;">
                             No Image
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            <p class="card-subtitle mb-2 text-muted" style="font-size:0.8rem;">
                                Published: {{ $blog->published_at?->format('Y-m-d') ?? '-' }}
                            </p>
                            <p class="card-text">{{ \Illuminate\Support\Str::limit($blog->content, 80) }}</p>
                        </div>
                        <div class="mt-3 d-flex justify-content-end gap-2">
                            <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('blogs.destroy', $blog) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this blog?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                No blogs found.
            </div>
        @endforelse
    </div>
</div>
@endsection
