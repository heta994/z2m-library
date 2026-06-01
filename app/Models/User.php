<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'vendor_id',
        'organization_name',
        'role_title',
        'contact_email',
        'phone_number',
        'city',
        'country',
        'website',
        'linkedin_profile',
        'bio',
        'expertise_tags',
        'is_verified',
        // Vendor fields
        'brand_name',
        'company_name',
        'contact_phone',
        'vendor_metadata',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'expertise_tags' => 'array',
            'is_verified' => 'boolean',
            'vendor_metadata' => 'array',
        ];
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function roleRequests()
    {
        return $this->hasMany(RoleRequest::class);
    }

    /** Check if user has a pending request for a given role */
    public function hasPendingRoleRequest(string $role): bool
    {
        return $this->roleRequests()
            ->where('role', $role)
            ->where('status', 'pending')
            ->exists();
    }
}
