<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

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
            'is_super_admin' => 'boolean',
        ];
    }

    public function adminRole(): BelongsTo
    {
        return $this->belongsTo(SwRole::class, 'sw_role_id');
    }

    public function hasAdminPermission(string $permission): bool
    {
        if ($this->role !== 'admin' || (string) $this->status !== '1') {
            return false;
        }
        if ($this->is_super_admin) {
            return true;
        }
        $this->loadMissing('adminRole.permissions');

        return $this->adminRole?->module === 'user'
            && $this->adminRole?->guard_name === 'web'
            && $this->adminRole->permissions->contains(fn ($item) => $item->name === $permission
                && $item->role_module === 'user' && $item->guard_name === 'web');
    }

    public function canAssignAdminRole(SwRole $role): bool
    {
        return $this->is_super_admin || $role->permissions->every(fn ($permission) => $this->hasAdminPermission($permission->name));
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }
}
