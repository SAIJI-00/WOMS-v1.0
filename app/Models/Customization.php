<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customization extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'id',
        'type',
        'category',
        'content',
        'created_at',
        'updated_at',
    ];
    protected $dates = ['deleted_at'];

}
