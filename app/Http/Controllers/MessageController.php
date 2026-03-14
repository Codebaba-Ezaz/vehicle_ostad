<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // send message to vehicle owner
    public function send(Request $request, $vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);

        // cannot message yourself
        if (Auth::id() == $vehicle->user_id) {
            return back()->with('error', 'You cannot message yourself.');
        }

        if (!$vehicle->is_active) {
            return back()->with('error', 'This vehicle is not available.');
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $vehicle->user_id,
            'vehicle_id'  => $vehicleId,
            'message'     => $request->message,
        ]);

        return back()->with('success', 'Message sent!');
    }

    // show inbox
    public function inbox()
    {
        // get conversations grouped by sender + vehicle
        $messages = Message::with(['sender', 'vehicle.primaryImage'])
            ->where('receiver_id', Auth::id())
            ->latest()
            ->get();

        return view('messages.inbox', compact('messages'));
    }

    // show sent messages
    public function sent()
    {
        $messages = Message::with(['receiver', 'vehicle.primaryImage'])
            ->where('sender_id', Auth::id())
            ->latest()
            ->get();

        return view('messages.sent', compact('messages'));
    }

    // mark message as read
    public function markRead($id)
    {
        $message = Message::findOrFail($id);

        if (Auth::id() != $message->receiver_id) {
            abort(403);
        }

        $message->update(['is_read' => true]);

        return back();
    }
}
