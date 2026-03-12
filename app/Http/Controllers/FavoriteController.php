<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function store(Vehicle $vehicle): RedirectResponse
    {
        if (! $vehicle->is_active) {
            abort(404);
        }

        if ($vehicle->user_id === Auth::id()) {
            return back()->withErrors(['favorite' => 'You cannot favorite your own post.']);
        }

        Favorite::firstOrCreate([
            'user_id' => Auth::id(),
            'vehicle_id' => $vehicle->id,
        ]);

        return back()->with('success', 'Vehicle added to favorites.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        Favorite::query()
            ->where('user_id', Auth::id())
            ->where('vehicle_id', $vehicle->id)
            ->delete();

        return back()->with('success', 'Vehicle removed from favorites.');
    }
}
