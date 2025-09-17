<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkReviewStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'pra_id',
        'date_verified',
        'date_reviewed',
        'date_noted',
        'created_at',
        'updated_at',
    ];

    public function personnelRequestAssessment(): BelongsTo
    {
        return $this->belongsTo(PersonnelRequestAssessment::class, 'pra_id'); // Ensure 'pra_id' exists in WorkReviewStatus table
    }
}
