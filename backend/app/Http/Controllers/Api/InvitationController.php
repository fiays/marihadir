<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Http\Requests\StoreInvitationRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class InvitationController extends Controller
{
    public function index(Request $request)
    {
        $invitations = $request->user()->invitations()->with('template')->get();
        return response()->json(['data' => $invitations]);
    }

    public function store(StoreInvitationRequest $request)
    {
        $data = $request->validated();
        
        // Generate unique slug
        $slug = Str::slug($data['title']) . '-' . Str::random(5);
        $data['slug'] = $slug;
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $invitation = Invitation::create($data);

        return response()->json([
            'message' => 'Invitation created successfully',
            'data' => $invitation
        ], 201);
    }

    public function show(Invitation $invitation)
    {
        return response()->json(['data' => $invitation->load('template', 'rsvps')]);
    }

    public function update(StoreInvitationRequest $request, Invitation $invitation)
    {
        // Simple authorization check
        if ($invitation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            // Delete old image
            if ($invitation->cover_image) {
                Storage::disk('public')->delete($invitation->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $invitation->update($data);

        return response()->json([
            'message' => 'Invitation updated successfully',
            'data' => $invitation
        ]);
    }

    public function destroy(Request $request, Invitation $invitation)
    {
        if ($invitation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($invitation->cover_image) {
            Storage::disk('public')->delete($invitation->cover_image);
        }

        $invitation->delete();

        return response()->json(['message' => 'Invitation deleted successfully']);
    }

    // Public method
    public function showPublic($slug)
    {
        $invitation = Invitation::where('slug', $slug)->with('template', 'rsvps')->firstOrFail();
        return response()->json(['data' => $invitation]);
    }
}
