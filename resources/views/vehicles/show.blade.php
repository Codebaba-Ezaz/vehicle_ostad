@extends('layouts.app')

@section('title', $vehicle->title)

@section('content')
<div class="row">
    <div class="col-md-8">
        {{-- image gallery --}}
        @if($vehicle->images->count() > 0)
            <div id="vehicleCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                <div class="carousel-inner rounded">
                    @foreach($vehicle->images as $index => $image)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 class="d-block w-100" style="height:400px; object-fit:cover;"
                                 alt="Vehicle Image">
                        </div>
                    @endforeach
                </div>
                @if($vehicle->images->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#vehicleCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#vehicleCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                @endif
            </div>
        @endif

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h2>{{ $vehicle->title }}</h2>
                <p class="text-muted">{{ $vehicle->brand }} {{ $vehicle->model }} &bull; {{ $vehicle->year }}</p>
                <h3 class="text-success">${{ number_format($vehicle->price, 2) }}</h3>

                <table class="table table-bordered mt-3">
                    <tr>
                        <th>Mileage</th>
                        <td>{{ $vehicle->mileage ? number_format($vehicle->mileage) . ' km' : 'N/A' }}</td>
                        <th>Fuel Type</th>
                        <td>{{ ucfirst($vehicle->fuel_type ?? 'N/A') }}</td>
                    </tr>
                    <tr>
                        <th>Condition</th>
                        <td>{{ ucfirst($vehicle->condition ?? 'N/A') }}</td>
                        <th>Status</th>
                        <td>
                            <span class="badge {{ $vehicle->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $vehicle->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                </table>

                @if($vehicle->description)
                    <h5>Description</h5>
                    <p>{{ $vehicle->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- seller info --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-dark text-white">Seller Info</div>
            <div class="card-body">
                <p><strong>{{ $vehicle->user->name }}</strong></p>
                @if($vehicle->user->phone)
                    <p>📞 {{ $vehicle->user->phone }}</p>
                @endif
                @if($vehicle->user->address)
                    <p>📍 {{ $vehicle->user->address }}</p>
                @endif
            </div>
        </div>

        @auth
            @if(Auth::id() != $vehicle->user_id && $vehicle->is_active)
                {{-- favorite button --}}
                <form method="POST" action="{{ route('favorites.toggle', $vehicle->id) }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn w-100 {{ $vehicle->isFavoritedBy(Auth::id()) ? 'btn-danger' : 'btn-outline-danger' }}">
                        {{ $vehicle->isFavoritedBy(Auth::id()) ? '❤ Remove Favorite' : '🤍 Add to Favorites' }}
                    </button>
                </form>

                {{-- send message --}}
                <div class="card shadow-sm">
                    <div class="card-header">Send Message to Seller</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('messages.send', $vehicle->id) }}">
                            @csrf
                            <div class="mb-2">
                                <textarea name="message" class="form-control" rows="4"
                                    placeholder="Hi, I'm interested in this vehicle..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Send Message</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- owner controls --}}
            @if(Auth::id() == $vehicle->user_id)
                <div class="card shadow-sm">
                    <div class="card-header">Manage Your Post</div>
                    <div class="card-body d-grid gap-2">
                        <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-warning">Edit</a>

                        <form method="POST" action="{{ route('vehicles.toggle', $vehicle->id) }}">
                            @csrf
                            <button type="submit" class="btn w-100 {{ $vehicle->is_active ? 'btn-secondary' : 'btn-success' }}">
                                {{ $vehicle->is_active ? 'Deactivate Post' : 'Activate Post' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('vehicles.destroy', $vehicle->id) }}"
                              onsubmit="return confirm('Delete this vehicle? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">Delete Post</button>
                        </form>
                    </div>
                </div>
            @endif
        @else
            <div class="alert alert-info">
                <a href="{{ route('login') }}">Login</a> to favorite or contact seller.
            </div>
        @endauth
    </div>
</div>
@endsection
