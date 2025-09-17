<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id',
        'user_id',
        'control_num',
        'date_need',
        'time_need',
        'description',
        'location',
        'status',
        'is_admin_approved'
    ];

    /**
     * Get the user that owns the service request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the selected services for the service request.
     */
    public function selectedServices(): HasMany
    {
        return $this->hasMany(SelectedService::class);
    }

    public function adminRequestAssessment()
    {
        return $this->hasOne(AdminRequestAssessment::class, 'service_request_id'); // Make sure the foreign key is correct
    }
    /**
     * Generate a control number for the service request.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->control_num = now()->year . '-' . now()->month . '-' . (self::max('id') + 1);
        });
    }
}
