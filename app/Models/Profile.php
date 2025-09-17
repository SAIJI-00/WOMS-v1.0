<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fname',
        'midname',
        'lname',
        'prefix',
        'num',
        'department',
        'profile_image',
        'e_signature',
    ];

    /**
     * Get the user that owns the profile.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
