<?php

namespace App\Http\Controllers;

use App\Models\SessionBooking;
use Illuminate\Http\Request;

class SessionBookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->role === 'mentor') {
            $bookings = SessionBooking::where('mentor_id', $user->id)->with('startup')->get();
        } else {
            $bookings = SessionBooking::where('startup_id', $user->id)->with('mentor')->get();
        }

        return response()->json($bookings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mentor_id' => 'required|string',
            'scheduled_at' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $booking = SessionBooking::create([
            'startup_id' => $request->user()->id,
            'mentor_id' => $validated['mentor_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Session booking requested', 'booking' => $booking], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,completed',
            'meeting_link' => 'nullable|url'
        ]);

        $booking = SessionBooking::findOrFail($id);

        // Optional: Ensure only mentor can approve/reject

        $booking->update($validated);

        return response()->json(['message' => 'Booking updated', 'booking' => $booking]);
    }
}
