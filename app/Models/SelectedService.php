<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SelectedService extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'service_request_id',
        'service_detail_id',
        'other_service',
    ];

    /**
     * Get the service request that owns the selected service.
     */
    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    /**
     * Get the service detail that owns the selected service.
     */
    public function serviceDetail(): BelongsTo
    {
        return $this->belongsTo(ServiceDetails::class);
    }
}
