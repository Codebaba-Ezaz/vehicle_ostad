@extends('layouts.app')

@section('title', 'Post Vehicle')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Post Your Vehicle for Sale</h4>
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

                <form method="POST" action="{{ route('vehicles.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Post Title *</label>
                            <input type="text" name="title" class="form-control"
                                   placeholder="e.g. 2019 Toyota Camry - Good Condition"
                                   value="{{ old('title') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brand *</label>
                            <input type="text" name="brand" class="form-control"
                                   placeholder="Toyota, Honda, BMW..."
                                   value="{{ old('brand') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model *</label>
                            <input type="text" name="model" class="form-control"
                                   placeholder="Camry, Civic, X5..."
                                   value="{{ old('model') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Year *</label>
                            <input type="number" name="year" class="form-control"
                                   min="1900" max="{{ date('Y') + 1 }}"
                                   value="{{ old('year', date('Y')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Price ($) *</label>
                            <input type="number" name="price" class="form-control"
                                   min="0" step="0.01" value="{{ old('price') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Mileage (km)</label>
                            <input type="number" name="mileage" class="form-control"
                                   min="0" value="{{ old('mileage') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Fuel Type</label>
                            <select name="fuel_type" class="form-select">
                                <option value="">Select...</option>
                                <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Condition</label>
                            <select name="condition" class="form-select">
                                <option value="">Select...</option>
                                <option value="new" {{ old('condition') == 'new' ? 'selected' : '' }}>New</option>
                                <option value="used" {{ old('condition') == 'used' ? 'selected' : '' }}>Used</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                      placeholder="Tell buyers about your vehicle...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Vehicle Images * (you can select multiple)</label>
                            <input type="file" name="images[]" class="form-control"
                                   multiple accept="image/*" required>
                            <div class="form-text">Upload at least 1 image. First image will be the main photo.</div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Post Vehicle</button>
                            <a href="{{ route('vehicles.index') }}" class="btn btn-secondary ms-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
