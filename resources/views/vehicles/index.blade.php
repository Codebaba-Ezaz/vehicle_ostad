@extends('layouts.app')

@section('title', 'All Vehicles')

@section('content')

{{-- show last search from cookie --}}
@if(request()->cookie('last_search'))
    <div class="alert alert-info py-2 small">
        Your last search: <strong>{{ request()->cookie('last_search') }}</strong>
    </div>
@endif

<div class="row mb-4">
    <div class="col">
        <h2>Available Vehicles</h2>
    </div>
    <div class="col-md-4">
        <form method="GET" action="{{ route('vehicles.index') }}">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    placeholder="Search by brand, model..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>
    </div>
</div>

@if($vehicles->count() == 0)
    <div class="alert alert-warning">No vehicles found.</div>
@else
    <div class="row g-3">
        @foreach($vehicles as $vehicle)
            <div class="col-md-4">
                <div class="card vehicle-card shadow-sm h-100">
                    @if($vehicle->primaryImage)
                        <img src="{{ asset('storage/' . $vehicle->primaryImage->image_path) }}"
                             class="card-img-top" alt="{{ $vehicle->title }}">
                    @else
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center"
                             style="height:200px;">No Image</div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $vehicle->title }}</h5>
                        <p class="text-muted small mb-1">{{ $vehicle->brand }} {{ $vehicle->model }} - {{ $vehicle->year }}</p>
                        <p class="fw-bold text-success fs-5">${{ number_format($vehicle->price, 2) }}</p>
                        <p class="small text-muted">Posted by: {{ $vehicle->user->name }}</p>
                    </div>

                    <div class="card-footer">
                        <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-sm btn-primary w-100">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $vehicles->appends(request()->query())->links() }}
    </div>
@endif

@endsection
