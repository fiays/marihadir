<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invitation_id', 'name', 'guest_count', 'message'])]
class Rsvp extends Model
{
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
