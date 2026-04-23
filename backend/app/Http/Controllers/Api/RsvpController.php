<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Invitation;
use App\Models\Rsvp;
use App\Http\Requests\StoreRsvpRequest;

class RsvpController extends Controller
{
    // List RSVPs for a specific invitation (for owner)
    public function index(Request $request, Invitation $invitation)
    {
        if ($invitation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json(['data' => $invitation->rsvps]);
    }

    // Public store RSVP
    public function store(StoreRsvpRequest $request, $slug)
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $data = $request->validated();
        $data['invitation_id'] = $invitation->id;

        $rsvp = Rsvp::create($data);

        return response()->json([
            'message' => 'RSVP submitted successfully',
            'data' => $rsvp
        ], 201);
    }
}
