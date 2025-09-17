<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceDetails extends Model
{
    use SoftDeletes,HasFactory;

    protected $fillable = [
        'id',
        'service_name',
        'service_description',
    ];

    /**
     * Get the selected services for the service detail.
     */
    public function selectedServices(): HasMany
    {
        return $this->hasMany(SelectedService::class);
    }
}
