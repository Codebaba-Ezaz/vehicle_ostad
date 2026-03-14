<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    // show all active vehicles (public listing)
    public function index(Request $request)
    {
        $query = Vehicle::with(['user', 'primaryImage'])->where('is_active', true);

        // simple search filter
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('brand', 'like', "%$search%")
                  ->orWhere('model', 'like', "%$search%");
            });
        }

        // save last search in cookie
        $cookie = null;
        if ($request->has('search')) {
            $cookie = cookie('last_search', $request->search, 60 * 24);
        }

        $vehicles = $query->latest()->paginate(9);

        $response = view('vehicles.index', compact('vehicles'));

        if ($cookie) {
            return $response->withCookie($cookie);
        }

        return $response;
    }

    // show single vehicle detail
    public function show($id)
    {
        $vehicle = Vehicle::with(['user', 'images', 'favorites'])->findOrFail($id);

        // only show if active or if owner is viewing
        if (!$vehicle->is_active && Auth::id() != $vehicle->user_id) {
            abort(404);
        }

        // track last viewed vehicle in cookie
        $cookie = cookie('last_viewed_vehicle', $id, 60 * 24 * 7);

        return view('vehicles.show', compact('vehicle'))->withCookie($cookie);
    }

    // show create form
    public function create()
    {
        return view('vehicles.create');
    }

    // store new vehicle
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'brand'       => 'required|string|max:100',
            'model'       => 'required|string|max:100',
            'year'        => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price'       => 'required|numeric|min:0',
            'mileage'     => 'nullable|integer|min:0',
            'fuel_type'   => 'nullable|in:petrol,diesel,electric,hybrid',
            'condition'   => 'nullable|in:new,used',
            'description' => 'nullable|string',
            'images'      => 'required|array|min:1',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // create the vehicle
        $vehicle = Vehicle::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'brand'       => $request->brand,
            'model'       => $request->model,
            'year'        => $request->year,
            'price'       => $request->price,
            'mileage'     => $request->mileage,
            'fuel_type'   => $request->fuel_type,
            'condition'   => $request->condition,
            'description' => $request->description,
            'is_active'   => true,
        ]);

        // upload multiple images
        if ($request->hasFile('images')) {
            $isFirst = true;
            foreach ($request->file('images') as $image) {
                $path = $image->store('vehicles', 'public');

                VehicleImage::create([
                    'vehicle_id' => $vehicle->id,
                    'image_path' => $path,
                    'is_primary' => $isFirst, // first image is primary
                ]);

                $isFirst = false;
            }
        }

        return redirect()->route('vehicles.show', $vehicle->id)->with('success', 'Vehicle posted successfully!');
    }

    // show edit form
    public function edit($id)
    {
        $vehicle = Vehicle::with('images')->findOrFail($id);

        // only owner can edit
        if (Auth::id() != $vehicle->user_id) {
            abort(403, 'You cannot edit this post.');
        }

        return view('vehicles.edit', compact('vehicle'));
    }

    // update vehicle
    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        if (Auth::id() != $vehicle->user_id) {
            abort(403);
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'brand'       => 'required|string|max:100',
            'model'       => 'required|string|max:100',
            'year'        => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price'       => 'required|numeric|min:0',
            'mileage'     => 'nullable|integer|min:0',
            'fuel_type'   => 'nullable|in:petrol,diesel,electric,hybrid',
            'condition'   => 'nullable|in:new,used',
            'description' => 'nullable|string',
            'images'      => 'nullable|array',
            'images.*'    => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $vehicle->update($request->only([
            'title', 'brand', 'model', 'year', 'price',
            'mileage', 'fuel_type', 'condition', 'description',
        ]));

        // if new images uploaded, add them
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('vehicles', 'public');
                VehicleImage::create([
                    'vehicle_id' => $vehicle->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        return redirect()->route('vehicles.show', $vehicle->id)->with('success', 'Vehicle updated!');
    }

    // delete vehicle
    public function destroy($id)
    {
        $vehicle = Vehicle::with('images')->findOrFail($id);

        if (Auth::id() != $vehicle->user_id) {
            abort(403);
        }

        // delete images from storage
        foreach ($vehicle->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $vehicle->delete();

        return redirect()->route('my.vehicles')->with('success', 'Vehicle deleted.');
    }

    // toggle active/inactive
    public function toggleActive($id)
    {
        $vehicle = Vehicle::findOrFail($id);

        if (Auth::id() != $vehicle->user_id) {
            abort(403);
        }

        $vehicle->is_active = !$vehicle->is_active;
        $vehicle->save();

        $status = $vehicle->is_active ? 'activated' : 'deactivated';
        return back()->with('success', 'Post ' . $status . '.');
    }

    // my vehicles list
    public function myVehicles()
    {
        $vehicles = Vehicle::with('primaryImage')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('vehicles.my-vehicles', compact('vehicles'));
    }

    // delete a single image
    public function deleteImage($imageId)
    {
        $image = VehicleImage::findOrFail($imageId);
        $vehicle = $image->vehicle;

        if (Auth::id() != $vehicle->user_id) {
            abort(403);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image removed.');
    }
}
