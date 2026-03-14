@extends('layouts.app')

@section('title', 'My Favorites')

@section('content')
<h2 class="mb-4">❤ My Favorites</h2>

@if($favorites->count() == 0)
    <div class="alert alert-info">You have no favorited vehicles yet.</div>
@else
    <div class="row g-3">
        @foreach($favorites as $fav)
            @if($fav->vehicle)
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        @if($fav->vehicle->primaryImage)
                            <img src="{{ asset('storage/' . $fav->vehicle->primaryImage->image_path) }}"
                                 class="card-img-top" style="height:180px; object-fit:cover;">
                        @endif
                        <div class="card-body">
                            <h6>{{ $fav->vehicle->title }}</h6>
                            <p class="text-success fw-bold">${{ number_format($fav->vehicle->price, 2) }}</p>
                            <p class="small text-muted">Seller: {{ $fav->vehicle->user->name }}</p>
                        </div>
                        <div class="card-footer d-flex gap-2">
                            <a href="{{ route('vehicles.show', $fav->vehicle->id) }}" class="btn btn-sm btn-primary">View</a>
                            <form method="POST" action="{{ route('favorites.toggle', $fav->vehicle->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif
@endsection
