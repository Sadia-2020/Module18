<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function inbox(): View
    {
        $receivedMessages = Auth::user()
            ->receivedMessages()
            ->with(['sender:id,name,email', 'vehicle:id,title'])
            ->latest()
            ->paginate(15);

        return view('messages.inbox', compact('receivedMessages'));
    }

    public function store(Request $request, Vehicle $vehicle): RedirectResponse
    {
        if (! $vehicle->is_active) {
            abort(404);
        }

        if ($vehicle->user_id === Auth::id()) {
            return back()->withErrors(['message' => 'You cannot send message to your own post.']);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        Message::create([
            'vehicle_id' => $vehicle->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $vehicle->user_id,
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Message sent to seller.');
    }
}
