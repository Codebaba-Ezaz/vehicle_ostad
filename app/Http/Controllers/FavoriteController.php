<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // toggle favorite
    public function toggle($vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);

        // only active vehicles can be favorited
        if (!$vehicle->is_active) {
            return back()->with('error', 'This vehicle is not available.');
        }

        $existing = Favorite::where('user_id', Auth::id())
            ->where('vehicle_id', $vehicleId)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from favorites.');
        } else {
            Favorite::create([
                'user_id'    => Auth::id(),
                'vehicle_id' => $vehicleId,
            ]);
            return back()->with('success', 'Added to favorites!');
        }
    }

    // show my favorites
    public function myFavorites()
    {
        $favorites = Favorite::with(['vehicle.primaryImage', 'vehicle.user'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('favorites.index', compact('favorites'));
    }
}
