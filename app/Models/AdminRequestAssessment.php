<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminRequestAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'service_request_id',
        'personnel_id',
        'priority_level',
        'work_complexity',
        'remarks',
        'is_personnel_assess',
    ];

    /**
     * Get the service request that owns the admin request assessment.
     */
    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    /**
     * Get the personnel that owns the admin request assessment.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'personnel_id');
    }

    public function personnelRequestAssessment()
    {
        return $this->hasOne(PersonnelRequestAssessment::class, 'ara_id');
    }
}
