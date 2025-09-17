<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materials extends Model
{
    use SoftDeletes, HasFactory;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'id',
        'material_name',
        'material_description',
        'material_stocks',
        'material_unit',
        'created_at',
        'updated_at',
    ];

    public function withdrawnMaterials()
    {
        return $this->hasMany(WithdrawnMaterials::class, 'material_id');
    }
}
