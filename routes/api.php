<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MentorshipController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'store']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // Browse Mentors (Startups only)
    Route::get('/mentors', [ProfileController::class, 'indexMentors']);

    // Mentorship Requests
    Route::get('/requests', [MentorshipController::class, 'index']); // Get all requests for the user
    Route::post('/requests', [MentorshipController::class, 'store']); // Send a request (Startup)
    Route::put('/requests/{request}', [MentorshipController::class, 'update']); // Accept/Reject (Mentor)

    // Session Bookings
    Route::get('/bookings', [\App\Http\Controllers\SessionBookingController::class, 'index']);
    Route::post('/bookings', [\App\Http\Controllers\SessionBookingController::class, 'store']);
    Route::put('/bookings/{id}/status', [\App\Http\Controllers\SessionBookingController::class, 'updateStatus']);

    // Messages (Chat Foundation)
    Route::get('/messages/{userId}', [\App\Http\Controllers\MessageController::class, 'getConversation']);
    Route::post('/messages', [\App\Http\Controllers\MessageController::class, 'sendMessage']);
});
