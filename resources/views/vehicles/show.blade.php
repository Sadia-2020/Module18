@extends('layouts.app')

@section('content')
<div class="card">
    <div class="row" style="justify-content: space-between; align-items: flex-start;">
        <div>
            <h2 style="margin:0;">{{ $vehicle->title }}</h2>
            <p class="text-muted">{{ $vehicle->brand }} {{ $vehicle->model }} - {{ $vehicle->year }} | {{ $vehicle->location }}</p>
        </div>
        <div>
            <h3 style="margin:0;">${{ number_format($vehicle->price) }}</h3>
            <p class="text-muted" style="margin:4px 0 0;">Favorites: {{ $vehicle->favorites_count }}</p>
        </div>
    </div>

    <div class="grid" style="margin-top:12px;">
        @foreach ($vehicle->images as $image)
            <img src="{{ Storage::url($image->image_path) }}" alt="{{ $vehicle->title }}" class="vehicle-image">
        @endforeach
    </div>

    <div class="grid" style="margin-top:16px; grid-template-columns: 2fr 1fr;">
        <div class="card" style="background:#f8fafc;">
            <h3>Description</h3>
            <p>{{ $vehicle->description }}</p>
            <p><strong>Mileage:</strong> {{ number_format($vehicle->mileage) }} km</p>
            <p><strong>Fuel Type:</strong> {{ $vehicle->fuel_type }}</p>
            <p><strong>Transmission:</strong> {{ $vehicle->transmission }}</p>
            <p><strong>Condition:</strong> {{ $vehicle->vehicle_condition }}</p>
            <p><strong>Status:</strong> {{ $vehicle->is_active ? 'Active' : 'Inactive' }}</p>
        </div>

        <div class="card" style="background:#f8fafc;">
            <h3>Seller</h3>
            <p><strong>Name:</strong> {{ $vehicle->user->name }}</p>
            <p><strong>Email:</strong> {{ $vehicle->user->email }}</p>
            <p><strong>Phone:</strong> {{ $vehicle->user->phone ?: 'N/A' }}</p>

            @auth
                @if (auth()->id() !== $vehicle->user_id)
                    @if ($isFavorited)
                        <form action="{{ route('favorites.destroy', $vehicle) }}" method="POST" class="mt">
                            @csrf
                            @method('DELETE')
                            <button class="btn-warning" type="submit">Remove Favorite</button>
                        </form>
                    @else
                        <form action="{{ route('favorites.store', $vehicle) }}" method="POST" class="mt">
                            @csrf
                            <button type="submit">Add to Favorite</button>
                        </form>
                    @endif

                    <form action="{{ route('messages.store', $vehicle) }}" method="POST" class="mt">
                        @csrf
                        <label>Send Message</label>
                        <textarea name="message" rows="4" placeholder="I am interested in your vehicle..."></textarea>
                        <button type="submit" class="mt">Send</button>
                    </form>
                @endif
            @else
                <p class="text-muted">Login to favorite or send message.</p>
            @endauth
        </div>
    </div>
</div>
@endsection
