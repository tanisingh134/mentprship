<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class MentorProfile extends Model
{
    use HasFactory;
    protected $connection = 'mongodb';
    protected $fillable = [
        'user_id',
        'job_title',
        'company',
        'bio',
        'expertise',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

