@extends('layouts.app')

@section('title', 'Edit Vehicle')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Edit Vehicle Post</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- existing images --}}
                @if($vehicle->images->count() > 0)
                    <h6>Current Images</h6>
                    <div class="row g-2 mb-3">
                        @foreach($vehicle->images as $image)
                            <div class="col-3 position-relative">
                                <img src="{{ asset('storage/' . $image->image_path) }}"
                                     class="img-thumbnail" style="height:100px; object-fit:cover; width:100%;">
                                @if($image->is_primary)
                                    <span class="badge bg-success position-absolute top-0 start-0">Main</span>
                                @endif
                                <form method="POST" action="{{ route('vehicle.image.delete', $image->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100 mt-1"
                                            onclick="return confirm('Remove this image?')">Remove</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('vehicles.update', $vehicle->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Post Title *</label>
                            <input type="text" name="title" class="form-control"
                                   value="{{ old('title', $vehicle->title) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand *</label>
                            <input type="text" name="brand" class="form-control"
                                   value="{{ old('brand', $vehicle->brand) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model *</label>
                            <input type="text" name="model" class="form-control"
                                   value="{{ old('model', $vehicle->model) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Year *</label>
                            <input type="number" name="year" class="form-control"
                                   value="{{ old('year', $vehicle->year) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Price ($) *</label>
                            <input type="number" name="price" class="form-control" step="0.01"
                                   value="{{ old('price', $vehicle->price) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Mileage (km)</label>
                            <input type="number" name="mileage" class="form-control"
                                   value="{{ old('mileage', $vehicle->mileage) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fuel Type</label>
                            <select name="fuel_type" class="form-select">
                                <option value="">Select...</option>
                                @foreach(['petrol','diesel','electric','hybrid'] as $ft)
                                    <option value="{{ $ft }}" {{ old('fuel_type', $vehicle->fuel_type) == $ft ? 'selected' : '' }}>
                                        {{ ucfirst($ft) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Condition</label>
                            <select name="condition" class="form-select">
                                <option value="">Select...</option>
                                @foreach(['new','used'] as $cond)
                                    <option value="{{ $cond }}" {{ old('condition', $vehicle->condition) == $cond ? 'selected' : '' }}>
                                        {{ ucfirst($cond) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $vehicle->description) }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Add More Images</label>
                            <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-warning">Update Vehicle</button>
                            <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-secondary ms-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
