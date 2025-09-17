<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PersonnelRequestAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'ara_id',
        'status',
        'remarks',
        'pending_start',
        'start_date',
        'end_date',
    ];

    public function adminRequestAssessment(): BelongsTo
    {
        return $this->belongsTo(AdminRequestAssessment::class, 'ara_id');
    }

    public function workReviewStatus(): HasOne
    {
        return $this->hasOne(WorkReviewStatus::class, 'pra_id'); // Ensure 'pra_id' exists in WorkReviewStatus table
    }

    // Accessor for the status field
    public function getStatusAttribute($value)
    {
        return $this->is_completed && $value === 'inprogresswork' ? 'completework' : $value;
    }
    
    public function withdrawnMaterials()
    {
        return $this->hasMany(WithdrawnMaterials::class, 'pra_id');
    }
}
