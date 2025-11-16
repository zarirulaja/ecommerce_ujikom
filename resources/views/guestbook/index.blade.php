@extends('layouts.app')

@section('title', 'Guestbook')

@section('content')
<div class="container">
    <h2 class="mb-4">Guestbook</h2>

    <div class="row">
        <div class="col-md-8">
            <h4 class="mb-3">Recent Entries</h4>
            @forelse($entries as $entry)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title mb-1">{{ $entry->name }}</h5>
                            <p class="text-muted small mb-2">{{ $entry->email }}</p>
                        </div>
                        <div class="text-end">
                            <small class="text-muted">{{ $entry->created_at->diffForHumans() }}</small>
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <form action="{{ route('admin.guestbook.destroy', $entry) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger ms-2"
                                                onclick="return confirm('Delete this entry?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                    <p class="card-text">{{ $entry->message }}</p>
                </div>
            </div>
            @empty
            <div class="alert alert-info">No entries yet. Be the first to leave a message!</div>
            @endforelse

            <div class="d-flex justify-content-center">
                {{ $entries->links() }}
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Leave a Message</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('guestbook.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="4" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send"></i> Submit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
