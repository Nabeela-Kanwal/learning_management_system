<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SwPermission extends Model
{
    protected $fillable = ['name', 'module', 'role_module', 'guard_name'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(SwRole::class, 'sw_permission_role', 'permission_id', 'role_id');
    }
}
