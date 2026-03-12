@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Create Vehicle Sell Post</h2>
    <p class="text-muted">Fill all vehicle information and upload one or more images.</p>

    <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid" style="grid-template-columns: repeat(auto-fit,minmax(260px,1fr));">
            <div>
                <label>Post Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required>
            </div>
            <div>
                <label>Brand</label>
                <input type="text" name="brand" value="{{ old('brand') }}" required>
            </div>
            <div>
                <label>Model</label>
                <input type="text" name="model" value="{{ old('model') }}" required>
            </div>
            <div>
                <label>Year</label>
                <input type="number" name="year" value="{{ old('year') }}" min="1950" max="{{ date('Y') + 1 }}" required>
            </div>
            <div>
                <label>Price</label>
                <input type="number" name="price" value="{{ old('price') }}" min="1" required>
            </div>
            <div>
                <label>Mileage (km)</label>
                <input type="number" name="mileage" value="{{ old('mileage') }}" min="0" required>
            </div>
            <div>
                <label>Fuel Type</label>
                <select name="fuel_type" required>
                    <option value="">Choose</option>
                    <option value="Petrol" @selected(old('fuel_type') === 'Petrol')>Petrol</option>
                    <option value="Diesel" @selected(old('fuel_type') === 'Diesel')>Diesel</option>
                    <option value="Hybrid" @selected(old('fuel_type') === 'Hybrid')>Hybrid</option>
                    <option value="Electric" @selected(old('fuel_type') === 'Electric')>Electric</option>
                </select>
            </div>
            <div>
                <label>Transmission</label>
                <select name="transmission" required>
                    <option value="">Choose</option>
                    <option value="Manual" @selected(old('transmission') === 'Manual')>Manual</option>
                    <option value="Automatic" @selected(old('transmission') === 'Automatic')>Automatic</option>
                </select>
            </div>
            <div>
                <label>Condition</label>
                <select name="vehicle_condition" required>
                    <option value="">Choose</option>
                    <option value="New" @selected(old('vehicle_condition') === 'New')>New</option>
                    <option value="Used" @selected(old('vehicle_condition') === 'Used')>Used</option>
                </select>
            </div>
            <div>
                <label>Location</label>
                <input type="text" name="location" value="{{ old('location') }}" required>
            </div>
        </div>

        <label>Description</label>
        <textarea name="description" rows="5" required>{{ old('description') }}</textarea>

        <label>Vehicle Images (multiple allowed)</label>
        <input type="file" name="images[]" multiple accept="image/*" required>

        <button type="submit" class="mt">Publish Sell Post</button>
    </form>
</div>
@endsection
