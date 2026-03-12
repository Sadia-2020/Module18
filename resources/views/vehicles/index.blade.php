@extends('layouts.app')

@section('content')
<div class="row" style="justify-content: space-between; margin-bottom: 14px;">
    <h2 style="margin:0;">Active Vehicle Posts</h2>
    @auth
        <a class="btn" href="{{ route('vehicles.create') }}">Post New Vehicle</a>
    @endauth
</div>

<div class="grid">
    @forelse ($vehicles as $vehicle)
        <div class="card">
            @php $firstImage = $vehicle->images->first(); @endphp
            @if ($firstImage)
                <img src="{{ Storage::url($firstImage->image_path) }}" alt="{{ $vehicle->title }}" class="vehicle-image">
            @else
                <div class="vehicle-image" style="display:flex; align-items:center; justify-content:center;">No image</div>
            @endif

            <h3>{{ $vehicle->title }}</h3>
            <p class="text-muted" style="margin: 6px 0;">{{ $vehicle->brand }} {{ $vehicle->model }} - {{ $vehicle->year }}</p>
            <p><strong>${{ number_format($vehicle->price) }}</strong> | {{ number_format($vehicle->mileage) }} km</p>
            <p class="text-muted">Seller: {{ $vehicle->user->name }} | Favorites: {{ $vehicle->favorites_count }}</p>

            <div class="row mt">
                <a class="btn btn-secondary" href="{{ route('vehicles.show', $vehicle) }}">View Details</a>

                @auth
                    @if (in_array($vehicle->id, $favoriteVehicleIds))
                        <form action="{{ route('favorites.destroy', $vehicle) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-warning" type="submit">Unfavorite</button>
                        </form>
                    @else
                        <form action="{{ route('favorites.store', $vehicle) }}" method="POST">
                            @csrf
                            <button type="submit">Favorite</button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>
    @empty
        <div class="card">
            <p>No active vehicle posts yet.</p>
        </div>
    @endforelse
</div>

<div class="pagination">
    {{ $vehicles->links() }}
</div>
@endsection
