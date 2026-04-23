<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InvitationController;
use App\Http\Controllers\Api\RsvpController;

// Public API
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/invitations/public/{slug}', [InvitationController::class, 'showPublic']);
Route::post('/invitations/public/{slug}/rsvp', [RsvpController::class, 'store']);

// Protected API
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::apiResource('invitations', InvitationController::class);
    Route::get('/invitations/{invitation}/rsvps', [RsvpController::class, 'index']);
});
