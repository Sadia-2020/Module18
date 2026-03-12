@extends('layouts.app')

@section('content')
<h2>My Vehicle Posts</h2>

<div class="grid">
    @forelse ($vehicles as $vehicle)
        <div class="card">
            @php $firstImage = $vehicle->images->first(); @endphp
            @if ($firstImage)
                <img src="{{ Storage::url($firstImage->image_path) }}" alt="{{ $vehicle->title }}" class="vehicle-image">
            @endif

            <h3>{{ $vehicle->title }}</h3>
            <p class="text-muted">{{ $vehicle->brand }} {{ $vehicle->model }} - {{ $vehicle->year }}</p>
            <p>${{ number_format($vehicle->price) }} | {{ $vehicle->is_active ? 'Active' : 'Inactive' }}</p>
            <p class="text-muted">Favorites: {{ $vehicle->favorites_count }}</p>

            <div class="row mt">
                <a class="btn btn-secondary" href="{{ route('vehicles.show', $vehicle) }}">View</a>

                <form action="{{ route('vehicles.toggle-status', $vehicle) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn-warning" type="submit">{{ $vehicle->is_active ? 'Deactivate' : 'Activate' }}</button>
                </form>

                <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn-danger" type="submit">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="card">
            <p>You do not have posts yet.</p>
        </div>
    @endforelse
</div>

<div class="pagination">
    {{ $vehicles->links() }}
</div>
@endsection
