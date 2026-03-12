<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::query()
            ->with(['user:id,name', 'images'])
            ->withCount('favorites')
            ->where('is_active', true)
            ->latest()
            ->paginate(9);

        $favoriteVehicleIds = Auth::check()
            ? Auth::user()->favorites()->pluck('vehicle_id')->all()
            : [];

        return view('vehicles.index', compact('vehicles', 'favoriteVehicleIds'));
    }

    public function create(): View
    {
        return view('vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1950', 'max:'.(date('Y') + 1)],
            'price' => ['required', 'integer', 'min:1'],
            'mileage' => ['required', 'integer', 'min:0'],
            'fuel_type' => ['required', 'string', 'max:50'],
            'transmission' => ['required', 'string', 'max:50'],
            'vehicle_condition' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $vehicle = Auth::user()->vehicles()->create([
            'title' => $validated['title'],
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'year' => $validated['year'],
            'price' => $validated['price'],
            'mileage' => $validated['mileage'],
            'fuel_type' => $validated['fuel_type'],
            'transmission' => $validated['transmission'],
            'vehicle_condition' => $validated['vehicle_condition'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'is_active' => true,
        ]);

        foreach ($request->file('images', []) as $image) {
            $path = $image->store('vehicle-images', 'public');
            $vehicle->images()->create(['image_path' => $path]);
        }

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Vehicle post created successfully.');
    }

    public function show(Vehicle $vehicle): View
    {
        if (! $vehicle->is_active && Auth::id() !== $vehicle->user_id) {
            abort(404);
        }

        $vehicle->load(['user:id,name,email,phone', 'images'])->loadCount('favorites');

        $isFavorited = Auth::check() && Auth::user()->favorites()->where('vehicle_id', $vehicle->id)->exists();

        return view('vehicles.show', compact('vehicle', 'isFavorited'));
    }

    public function myPosts(): View
    {
        $vehicles = Auth::user()
            ->vehicles()
            ->with('images')
            ->withCount('favorites')
            ->latest()
            ->paginate(10);

        return view('vehicles.my-posts', compact('vehicles'));
    }

    public function toggleStatus(Vehicle $vehicle): RedirectResponse
    {
        abort_if(Auth::id() !== $vehicle->user_id, 403);

        $vehicle->update([
            'is_active' => ! $vehicle->is_active,
        ]);

        return back()->with('success', 'Vehicle post status updated.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        abort_if(Auth::id() !== $vehicle->user_id, 403);

        foreach ($vehicle->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $vehicle->delete();

        return redirect()->route('vehicles.my-posts')->with('success', 'Vehicle post deleted.');
    }
}
