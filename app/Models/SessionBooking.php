<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class SessionBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'startup_id',
        'mentor_id',
        'scheduled_at',
        'status', // e.g., 'pending', 'approved', 'rejected', 'completed'
        'meeting_link',
        'notes',
    ];

    public function startup()
    {
        return $this->belongsTo(User::class, 'startup_id');
    }

    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }
}
