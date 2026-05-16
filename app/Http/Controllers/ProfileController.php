<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'startup') {
            return response()->json($user->load('startupProfile'));
        } elseif ($user->role === 'mentor') {
            return response()->json($user->load('mentorProfile'));
        }
        return response()->json($user);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'startup') {
            $validated = $request->validate([
                'company_name' => 'required|string',
                'description' => 'required|string',
                'industry' => 'required|string',
                'stage' => 'required|in:idea,mvp,scaling',
            ]);
            $profile = $user->startupProfile()->create($validated);
        } elseif ($user->role === 'mentor') {
            $validated = $request->validate([
                'job_title' => 'required|string',
                'company' => 'required|string',
                'bio' => 'required|string',
                'expertise' => 'required|string',
            ]);
            $profile = $user->mentorProfile()->create($validated);
        }

        return response()->json($profile, 201);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'startup' && $user->startupProfile) {
            $user->startupProfile->update($request->all());
            return response()->json($user->startupProfile);
        } elseif ($user->role === 'mentor' && $user->mentorProfile) {
            $user->mentorProfile->update($request->all());
            return response()->json($user->mentorProfile);
        }

        return response()->json(['message' => 'Profile not found'], 404);
    }

    public function indexMentors()
    {
        $mentors = User::where('role', 'mentor')->with('mentorProfile')->get();
        return response()->json($mentors);
    }
}
