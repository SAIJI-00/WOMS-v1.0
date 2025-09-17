<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WithdrawnMaterials extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'pra_id',
        'material_id',
        'material_deducted_stocks',
        'material_deducted_unit',
        'created_at',
        'updated_at',
    ];

    public function personnelRequestAssessment()
    {
        return $this->belongsTo(PersonnelRequestAssessment::class, 'pra_id');
    }

    public function materials()
    {
        return $this->belongsTo(Materials::class, 'material_id');
    }
}
