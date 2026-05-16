<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MentorshipRequest;

class MentorshipController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'startup') {
            $requests = $user->sentMentorshipRequests()->with('mentor.mentorProfile')->get();
        } else if ($user->role === 'mentor') {
            $requests = $user->receivedMentorshipRequests()->with('startup.startupProfile')->get();
        } else {
            $requests = [];
        }

        return response()->json($requests);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mentor_id' => 'required|exists:users,id',
            'message' => 'nullable|string',
        ]);

        $mentorshipRequest = $request->user()->sentMentorshipRequests()->create([
            'mentor_id' => $validated['mentor_id'],
            'message' => $validated['message'] ?? '',
            'status' => 'pending',
        ]);

        return response()->json($mentorshipRequest, 201);
    }

    public function update(Request $request, MentorshipRequest $mentorshipRequest)
    {
        // Only the mentor receiving the request can update it
        if ($request->user()->id !== $mentorshipRequest->mentor_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $mentorshipRequest->update(['status' => $validated['status']]);

        return response()->json($mentorshipRequest);
    }
}
