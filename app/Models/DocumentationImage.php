<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentationImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'pra_id',
        'work_phase',
        'image_hash',
        'image_path',
    ];

    /**
     * Get the service request that owns the documentation image.
     */
    public function personnelRequestAssessment(): BelongsTo
    {
        return $this->belongsTo(PersonnelRequestAssessment::class);
    }
}
