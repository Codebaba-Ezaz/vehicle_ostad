@extends('layouts.app')

@section('title', 'My Vehicles')

@section('content')
<h2 class="mb-4">My Vehicle Posts</h2>

@if($vehicles->count() == 0)
    <div class="alert alert-info">
        You have no posts yet. <a href="{{ route('vehicles.create') }}">Post your first vehicle!</a>
    </div>
@else
    <div class="row g-3">
        @foreach($vehicles as $vehicle)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    @if($vehicle->primaryImage)
                        <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}"
                             class="card-img-top" style="height:180px; object-fit:cover;" alt="">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:180px;">
                            <span class="text-muted">No Image</span>
                        </div>
                    @endif

                    <div class="card-body">
                        <h6>{{ $vehicle->title }}</h6>
                        <p class="text-success fw-bold">${{ number_format($vehicle->price, 2) }}</p>
                        <span class="badge {{ $vehicle->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $vehicle->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <div class="card-footer d-flex gap-2">
                        <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-sm btn-primary">View</a>
                        <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form method="POST" action="{{ route('vehicles.toggle', $vehicle->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $vehicle->is_active ? 'btn-secondary' : 'btn-success' }}">
                                {{ $vehicle->is_active ? 'Hide' : 'Show' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
