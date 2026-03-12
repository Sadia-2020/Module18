@extends('layouts.app')

@section('content')
<h2>Inbox</h2>

<div class="card">
    @forelse ($receivedMessages as $item)
        <div style="padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
            <p style="margin:0;"><strong>From:</strong> {{ $item->sender->name }} ({{ $item->sender->email }})</p>
            <p style="margin:4px 0;"><strong>Vehicle:</strong> <a href="{{ route('vehicles.show', $item->vehicle_id) }}">{{ $item->vehicle->title }}</a></p>
            <p style="margin:4px 0 0;">{{ $item->message }}</p>
            <small class="text-muted">{{ $item->created_at->format('d M Y H:i') }}</small>
        </div>
    @empty
        <p>No messages yet.</p>
    @endforelse

    <div class="pagination">
        {{ $receivedMessages->links() }}
    </div>
</div>
@endsection
