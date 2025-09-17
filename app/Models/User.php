<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $dates = ['deleted_at'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'email',
        'password',
        'user_type',
        'status',
        'oic_admin',
        'oic_gsuhead',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function scopeNonPending($query)
    {
        return $query->where('status', '!=', 'pending');
    }
    /**
     * Check if the user is an admin.
     */
    public function isAdmin()
    {
        return $this->user_type === 'admin';
    }

    /**
     * Check if the user is a requester.
     */
    public function isRequester()
    {
        return $this->user_type === 'requester';
    }

    /**
     * Check if the user is personnel.
     */
    public function isPersonnel()
    {
        return $this->user_type === 'personnel';
    }

    /**
     * Check if the user is staff.
     */
    public function isStaff()
    {
        return $this->user_type === 'staff';
    }
    public function profile():HasOne
    {
        return $this->hasOne(Profile::class);
    }
    public function serviceRequest():HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function adminRequestAssessments(): HasMany
    {
        return $this->hasMany(AdminRequestAssessment::class, 'personnel_id');
    }
}
