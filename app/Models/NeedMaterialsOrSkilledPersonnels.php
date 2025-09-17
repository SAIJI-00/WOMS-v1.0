<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NeedMaterialsOrSkilledPersonnels extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id',
        'ara_id',
        'need_type',
        'description',
        'quantity',
        'unit',
    ];

    /**
     * Get the service request that owns the personnel request assessment.
     */
    public function PersonnelRequestAssessment(): BelongsTo
    {
        return $this->belongsTo(PersonnelRequestAssessment::class);
    }
}
